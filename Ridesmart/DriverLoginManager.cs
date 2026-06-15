using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using TMPro;
using UnityEngine.Networking;
using System.Collections;

public class DriverLoginManager : MonoBehaviour
{
    [Header("UI")]
    public Button toDriverDashboard;
    public InputField EmailInput;
    public InputField PasswordInput;
    public TMP_Text ErrorMessage;

    [Header("API")]
    private const string loginUrl = "https://ridemsart.online/driver_login_api.php";
    private const string heartbeatUrl = "https://ridemsart.online/driver_heartbeat.php";
    private const string logoutUrl = "https://ridemsart.online/driver_logout.php";

    private int driverId = 0;
    private Coroutine heartbeatCoroutine;

    void Start()
    {
        toDriverDashboard.onClick.AddListener(OnDriverDashboardClick);
        ErrorMessage.text = "";
    }

    void OnDriverDashboardClick()
    {
        string username = EmailInput.text.Trim();
        string password = PasswordInput.text.Trim();

        if (string.IsNullOrEmpty(username) || string.IsNullOrEmpty(password))
        {
            ErrorMessage.text = "Enter username and password.";
            return;
        }

        StartCoroutine(LoginCoroutine(username, password));
    }

    IEnumerator LoginCoroutine(string username, string password)
    {
        ErrorMessage.text = "Logging in...";

        WWWForm form = new WWWForm();
        form.AddField("username", username);
        form.AddField("password", password);

        UnityWebRequest www = UnityWebRequest.Post(loginUrl, form);

        // Important for hosted servers
        www.SetRequestHeader("User-Agent", "UnityPlayer");
        www.timeout = 15;

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            Debug.LogError("LOGIN ERROR: " + www.error);
            Debug.LogError("URL: " + loginUrl);
            Debug.LogError("Server response: " + www.downloadHandler.text);

            ErrorMessage.text = "Network error: " + www.error;
            yield break;
        }

        string json = www.downloadHandler.text.Trim();
        Debug.Log("LOGIN RESPONSE: " + json);

        LoginResponse response = null;

        try
        {
            response = JsonUtility.FromJson<LoginResponse>(json);
        }
        catch
        {
            Debug.LogError("JSON parse failed: " + json);
            ErrorMessage.text = "Server response error.";
            yield break;
        }

        if (response != null && response.success)
        {
            driverId = response.driver.id;

            PlayerPrefs.SetInt("DriverId", driverId);
            PlayerPrefs.SetString("DriverUsername", response.driver.username);
            PlayerPrefs.SetString("DriverPlate", response.driver.plate_number);
            PlayerPrefs.SetString("DriverColor", response.driver.color);
            PlayerPrefs.Save();

            Debug.Log("Driver login success: " + response.driver.username);

            StartCoroutine(SendHeartbeat());
            heartbeatCoroutine = StartCoroutine(HeartbeatLoop());

            SceneManager.LoadScene("Booking");
        }
        else
        {
            ErrorMessage.text = response != null ? response.message : "Login failed.";
        }
    }

    IEnumerator SendHeartbeat()
    {
        if (driverId <= 0)
            yield break;

        WWWForm form = new WWWForm();
        form.AddField("driver_id", driverId);

        UnityWebRequest www = UnityWebRequest.Post(heartbeatUrl, form);
        www.timeout = 10;

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            Debug.LogWarning("Heartbeat failed: " + www.error);
        }
        else
        {
            Debug.Log("Heartbeat OK");
        }
    }

    IEnumerator HeartbeatLoop()
    {
        while (true)
        {
            yield return new WaitForSeconds(15f);
            StartCoroutine(SendHeartbeat());
        }
    }

    public void LogoutDriver()
    {
        StartCoroutine(SendLogout());
    }

    IEnumerator SendLogout()
    {
        if (driverId <= 0)
        {
            SceneManager.LoadScene("MainScene");
            yield break;
        }

        WWWForm form = new WWWForm();
        form.AddField("driver_id", driverId);

        UnityWebRequest www = UnityWebRequest.Post(logoutUrl, form);
        www.timeout = 10;

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            Debug.LogWarning("Logout error: " + www.error);
        }
        else
        {
            Debug.Log("Logout success");
        }

        PlayerPrefs.DeleteKey("DriverId");
        PlayerPrefs.DeleteKey("DriverUsername");
        PlayerPrefs.DeleteKey("DriverPlate");
        PlayerPrefs.DeleteKey("DriverColor");

        SceneManager.LoadScene("MainScene");
    }

    [System.Serializable]
    public class LoginResponse
    {
        public bool success;
        public string message;
        public DriverInfo driver;
    }

    [System.Serializable]
    public class DriverInfo
    {
        public int id;
        public string username;
        public string first_name;
        public string last_name;
        public string plate_number;
        public string color;
    }
}
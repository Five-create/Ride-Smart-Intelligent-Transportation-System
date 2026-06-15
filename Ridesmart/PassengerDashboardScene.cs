using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using TMPro;
using UnityEngine.Networking;
using System.Collections;

[System.Serializable]
public class LoginResponse
{
    public string status;
    public int id;
    public string username;
    public string full_name;
    public string email;
}

public class PassengerDashboardScene : MonoBehaviour
{
    public Button toPassengerDashboard;
    public InputField usernameInputField;
    public InputField passwordInputField;
    public TMP_Text errorMessage;

    void Start()
    {
        toPassengerDashboard.onClick.AddListener(LoginUser);
        errorMessage.text = "";
    }

    void LoginUser()
    {
        StartCoroutine(LoginRequest());
    }

    IEnumerator LoginRequest()
    {
        string url = "https://ridemsart.online/login_passenger.php";

        WWWForm form = new WWWForm();
        form.AddField("username", usernameInputField.text.Trim());
        form.AddField("password", passwordInputField.text.Trim());

        UnityWebRequest www = UnityWebRequest.Post(url, form);

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            errorMessage.text = "Server connection failed.";
            yield break;
        }

        LoginResponse response = JsonUtility.FromJson<LoginResponse>(www.downloadHandler.text);

        if (response.status == "success")
        {
            PassengerSession.passengerID = response.id;
            PassengerSession.username = response.username;
            PassengerSession.fullName = response.full_name;
            PassengerSession.email = response.email;

            // SAVE FULL NAME FOR BOOKING SYSTEM
            PlayerPrefs.SetString("PassengerFullName", response.full_name);
            PlayerPrefs.Save();

            SceneManager.LoadScene("PassengerHomeScene");
        }
        else if (response.status == "wrong_password")
        {
            errorMessage.text = "Wrong password.";
        }
        else
        {
            errorMessage.text = "Account not found.";
        }
    }
}
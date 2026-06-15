using UnityEngine;
using UnityEngine.Networking;
using UnityEngine.SceneManagement;
using System.Collections;

public class LogoutManager : MonoBehaviour
{
    [Tooltip("Your logout URL. Use PC IP for device builds instead of localhost.")]
    public string logoutURL =
    "https://ridemsart.online/driver_logout.php";


    // Public method you will wire to the button OnClick
    public void OnLogoutButtonClicked()
    {
        Debug.Log("[LogoutManager] Logout clicked. Starting logout coroutine...");
        StartCoroutine(SendLogoutAndGo());
    }

    private IEnumerator SendLogoutAndGo()
    {
        int driverId = PlayerPrefs.GetInt("DriverId", 0);

        if (driverId <= 0)
        {
            SceneManager.LoadScene("MainScene");
            yield break;
        }

        WWWForm form = new WWWForm();
        form.AddField("driver_id", driverId);

        UnityWebRequest www = UnityWebRequest.Post(logoutURL, form);
        www.timeout = 10;

        yield return www.SendWebRequest();

        Debug.Log("Logout response: " + www.downloadHandler.text);

        PlayerPrefs.DeleteKey("DriverId");
        PlayerPrefs.DeleteKey("DriverUsername");

        yield return new WaitForSeconds(0.5f);

        SceneManager.LoadScene("MainScene");
    }


}

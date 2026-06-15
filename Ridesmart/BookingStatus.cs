using System.Collections;
using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using UnityEngine.Networking;
using TMPro;

public class BookingStatus : MonoBehaviour
{
    // API URL
    private const string BASE_STATUS_URL = "https://ridemsart.online/get_trip_status.php";
    private const float STATUS_POLLING_INTERVAL = 3.0f;
    private const float ROTATION_SPEED = 360f;

    [Header("UI Handlers")]
    public GameObject NoActiveBookingHandler;
    public GameObject CurrentBookingStatusHandler;
    public GameObject ApprovedBookingHandler;
    public GameObject DriveDetailsHandler;

    [Header("Passenger Info")]
    public Text NamePassenger;

    [Header("Driver Info")]
    public Text DriverFullName;
    public Text DriverPlateNumber;

    [Header("Animations & Buttons")]
    public GameObject RefreshImage;
    public Button RefreshButton;
    public Button ViewDriveLocationBTN;
    public Button BackButton1;
    public Button BackButton2;

    private Coroutine refreshAnimationCoroutine;
    private Coroutine statusPollingCoroutine;

    private int activeTripId = -1;
    private bool isApproved = false;

    void Start()
    {
        // Initial UI Setup
        NoActiveBookingHandler.SetActive(true);
        CurrentBookingStatusHandler.SetActive(false);
        ApprovedBookingHandler.SetActive(false);
        DriveDetailsHandler.SetActive(false);

        // Button Listeners
        if (BackButton1 != null) BackButton1.onClick.AddListener(OnBackButtonClicked);
        if (BackButton2 != null) BackButton2.onClick.AddListener(OnBackButtonClicked);
        if (ViewDriveLocationBTN != null) ViewDriveLocationBTN.onClick.AddListener(OnViewDriverLocationClicked);
        if (RefreshButton != null) RefreshButton.onClick.AddListener(OnRefreshButtonClicked);

        LoadPassengerName();

        activeTripId = PlayerPrefs.GetInt("ActiveTripId", -1);

        if (BookScript.IsBookingConfirmed && activeTripId != -1)
        {
            statusPollingCoroutine = StartCoroutine(StartPollingForStatus());
            UpdateBookingUI();
        }
        else
        {
            activeTripId = -1;
            UpdateBookingUI();
        }
    }

    void OnDestroy()
    {
        if (statusPollingCoroutine != null)
            StopCoroutine(statusPollingCoroutine);
    }

    IEnumerator StartPollingForStatus()
    {
        while (!isApproved)
        {
            yield return StartCoroutine(CheckTripStatus());
            yield return new WaitForSeconds(STATUS_POLLING_INTERVAL);
        }
    }

    IEnumerator CheckTripStatus()
    {
        if (activeTripId == -1)
            yield break;

        WWWForm form = new WWWForm();
        form.AddField("trip_id", activeTripId.ToString());

        using (UnityWebRequest www = UnityWebRequest.Post(BASE_STATUS_URL, form))
        {
            yield return www.SendWebRequest();

            if (www.result == UnityWebRequest.Result.Success)
            {
                StatusResponse response = JsonUtility.FromJson<StatusResponse>(www.downloadHandler.text);

                if (response != null && !string.IsNullOrEmpty(response.status))
                {
                    string serverStatus = response.status.ToUpper();

                    if (serverStatus == "REQUESTED" || serverStatus == "PENDING")
                    {
                        isApproved = false;
                        UpdateBookingUI();
                    }

                    else if (serverStatus == "ACCEPTED" || serverStatus == "ONRIDE")
                    {
                        isApproved = true;

                        if (DriverFullName != null)
                            DriverFullName.text = response.driver_full_name ?? "Driver Found";

                        if (DriverPlateNumber != null)
                            DriverPlateNumber.text = response.driver_plate_number ?? "---";

                        UpdateBookingUI();
                    }

                    else if (serverStatus == "COMPLETED")
                    {
                        BookScript.IsBookingConfirmed = false;
                        PlayerPrefs.DeleteKey("ActiveTripId");

                        activeTripId = -1;
                        isApproved = false;

                        UpdateBookingUI();
                    }
                    else if (serverStatus == "CANCELLED")
                    {
                        BookScript.IsBookingConfirmed = false;
                        PlayerPrefs.DeleteKey("ActiveTripId");

                        activeTripId = -1;
                        isApproved = false;

                        UpdateBookingUI();
                    }
                }
            }
            else
            {
                Debug.LogError("Status check failed: " + www.error);
            }
        }
    }

    public void UpdateBookingUI()
    {
        if (!BookScript.IsBookingConfirmed || activeTripId == -1)
        {
            NoActiveBookingHandler.SetActive(true);
            CurrentBookingStatusHandler.SetActive(false);
            ApprovedBookingHandler.SetActive(false);
            DriveDetailsHandler.SetActive(false);
            return;
        }

        NoActiveBookingHandler.SetActive(false);

        if (isApproved)
        {
            CurrentBookingStatusHandler.SetActive(false);
            ApprovedBookingHandler.SetActive(true);
            DriveDetailsHandler.SetActive(true);

            if (RefreshImage != null)
                RefreshImage.SetActive(false);
        }
        else
        {
            CurrentBookingStatusHandler.SetActive(true);
            ApprovedBookingHandler.SetActive(false);
            DriveDetailsHandler.SetActive(false);

            if (RefreshImage != null)
                RefreshImage.SetActive(true);
        }
    }

    private void LoadPassengerName()
    {
        string firstName = PlayerPrefs.GetString("SavedFirstName", "Passenger");
        string lastName = PlayerPrefs.GetString("SavedLastName", "User");

        if (NamePassenger != null)
            NamePassenger.text = firstName + " " + lastName;
    }

    void OnRefreshButtonClicked()
    {
        if (activeTripId != -1)
            StartCoroutine(ManualStatusCheckAfterDelay(1.0f));
    }

    IEnumerator ManualStatusCheckAfterDelay(float delay)
    {
        if (RefreshImage != null)
            RefreshImage.SetActive(true);

        refreshAnimationCoroutine = StartCoroutine(RotateImageContinuous());

        yield return StartCoroutine(CheckTripStatus());
        yield return new WaitForSeconds(delay);

        if (refreshAnimationCoroutine != null)
            StopCoroutine(refreshAnimationCoroutine);

        if (RefreshImage != null)
            RefreshImage.transform.rotation = Quaternion.identity;

        UpdateBookingUI();
    }

    IEnumerator RotateImageContinuous()
    {
        while (true)
        {
            if (RefreshImage != null)
                RefreshImage.transform.Rotate(0, 0, -ROTATION_SPEED * Time.deltaTime);

            yield return null;
        }
    }

    void OnBackButtonClicked()
    {
        SceneManager.LoadScene("PassengerHomeScene");
    }

    void OnViewDriverLocationClicked()
    {
        SceneManager.LoadScene("PassengerInboxScene");
    }


}

[System.Serializable]
public class StatusResponse
{
    public string status;
    public string message;
    public string driver_full_name;
    public string driver_plate_number;
}
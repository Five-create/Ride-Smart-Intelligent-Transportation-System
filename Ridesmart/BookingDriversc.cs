using System.Collections;
using UnityEngine;
using UnityEngine.UI;
using UnityEngine.Networking;
using TMPro;
using UnityEngine.SceneManagement;

public class BookingDriversc : MonoBehaviour
{
    public AudioSource NotificationSound;
    public Button ChatPassengerButton;

    private int lastNotifiedTripId = -1;
    private const string UPDATE_LAST_SEEN_URL = "https://ridemsart.online/update_last_seen.php";
    private const string GET_TRIP_URL = "https://ridemsart.online/get_trip.php";
    private const string UPDATE_TRIP_URL = "https://ridemsart.online/update_trip_status.php";

    private const float POLLING_INTERVAL = 1f;
    private const float ROTATION_SPEED = 300f;

    public Button ToRouteButton;
    public Button ToInboxButton;
    public Button ToProfileButton;

    public GameObject NoCurrentBookingHandler;
    public GameObject CurrentBookingHandler;
    public GameObject TripInProgressBookingHandler;
    public GameObject OnRideBookingHandler;

    public TMP_Text PassengerName;
    public TMP_Text NoOfPassenger;
    public TMP_Text PickUpLocation;
    public TMP_Text DropOffLocation;

    public TMP_Text PassengerName2;
    public TMP_Text NoOfPassenger2;
    public TMP_Text PickupLocation2;
    public TMP_Text DropOffLocation2;

    public Button AcceptButton;
    public Button DeclineButton;
    public Button CancelTripButton;
    public Button ArrivedAtPickupButton;
    public Button CompleteBookingButton;

    public GameObject Loading;
    public GameObject RotatingImage;

    private int currentTripId = -1;
    private int lastCompletedTripId = -1;
    private string driverUsername = "";

    private Coroutine rotationCoroutine;

    void Start()
    {
        lastNotifiedTripId = -1;

        Loading.SetActive(false);

        // ✅ FIRST: load correct username
        driverUsername = PlayerPrefs.GetString("DriverUsername", "DRIVER_TEST");

        // ✅ THEN: start updating last_seen
        InvokeRepeating("CallUpdateLastSeen", 0f, 5f);

        ResetUI();
        ToRouteButton.onClick.AddListener(() => SceneManager.LoadScene("DriverDashboardScene"));
        ToInboxButton.onClick.AddListener(() => SceneManager.LoadScene("Inbox"));
        ToProfileButton.onClick.AddListener(() => SceneManager.LoadScene("Profile"));
        ChatPassengerButton.onClick.AddListener(OnChatPassengerButtonClicked);
        AcceptButton.onClick.AddListener(OnAcceptClicked);
        DeclineButton.onClick.AddListener(OnDeclineClicked);
        CancelTripButton.onClick.AddListener(OnCancelTripClicked);
        ArrivedAtPickupButton.onClick.AddListener(OnArrivedClicked);
        CompleteBookingButton.onClick.AddListener(OnCompleteClicked);

        StartCoroutine(CheckExistingTrip());
        StartCoroutine(PollTrips());

        Debug.Log("Driver Username Loaded: " + driverUsername);
    }

    void OnChatPassengerButtonClicked()
    {
        SceneManager.LoadScene("Inbox");
    }
    void ResetUI()
    {
        NoCurrentBookingHandler.SetActive(true);
        CurrentBookingHandler.SetActive(false);
        TripInProgressBookingHandler.SetActive(false);
        OnRideBookingHandler.SetActive(false);
    }

    IEnumerator CheckExistingTrip()
    {
        using (UnityWebRequest www = UnityWebRequest.Get(GET_TRIP_URL + "?driver_username=" + driverUsername))
        {
            yield return www.SendWebRequest();

            if (www.result != UnityWebRequest.Result.Success)
                yield break;

            HandleTripResponse(www.downloadHandler.text);
        }
    }

    IEnumerator PollTrips()
    {
        while (true)
        {
            yield return new WaitForSeconds(POLLING_INTERVAL);

            if (Loading.activeSelf) continue;

            using (UnityWebRequest www = UnityWebRequest.Get(GET_TRIP_URL + "?driver_username=" + driverUsername))
            {
                yield return www.SendWebRequest();

                if (www.result == UnityWebRequest.Result.Success)
                {
                    HandleTripResponse(www.downloadHandler.text);
                }
            }
        }
    }

    void HandleTripResponse(string json)
    {
        TripResponse response = JsonUtility.FromJson<TripResponse>(json);

        if (response == null || response.status != "trip_found")
        {
            ResetUI();
            return;
        }

        // 🔥 IGNORE OLD TRIPS
        if (response.trip_id <= lastCompletedTripId)
            return;

        // 🚨 BLOCK COMPLETED/CANCELLED
        if (response.trip_status == "COMPLETED" || response.trip_status == "CANCELLED")
        {
            currentTripId = -1;
            ResetUI();
            return;
        }

        // 🔥 PLAY SOUND ONLY FOR NEW TRIP
        if (response.trip_id != lastNotifiedTripId)
        {
            if (response.trip_status == "PENDING")
            {
                // 🔊 PLAY SOUND
                if (NotificationSound != null)
                    NotificationSound.Play();

                // 📳 VIBRATE PHONE
                Handheld.Vibrate();
            }

            lastNotifiedTripId = response.trip_id;
        }

        currentTripId = response.trip_id;

        PassengerName.text = response.passenger_name;
        NoOfPassenger.text = response.passenger_count;
        PickUpLocation.text = response.pickup;
        DropOffLocation.text = response.destination;

        PassengerName2.text = response.passenger_name;
        NoOfPassenger2.text = response.passenger_count;
        PickupLocation2.text = response.pickup;
        DropOffLocation2.text = response.destination;

        switch (response.trip_status)
        {
            case "PENDING":
                ShowCurrentBooking();
                break;

            case "ACCEPTED":
                ShowTripInProgress();
                break;

            case "ONRIDE":
                ShowOnRide();
                break;

            default:
                ResetUI();
                break;
        }
    }

    void ShowCurrentBooking()
    {
        NoCurrentBookingHandler.SetActive(false);
        CurrentBookingHandler.SetActive(true);
        TripInProgressBookingHandler.SetActive(false);
        OnRideBookingHandler.SetActive(false);
    }

    void ShowTripInProgress()
    {
        NoCurrentBookingHandler.SetActive(false);
        CurrentBookingHandler.SetActive(false);
        TripInProgressBookingHandler.SetActive(true);
        OnRideBookingHandler.SetActive(false);
    }

    void ShowOnRide()
    {
        NoCurrentBookingHandler.SetActive(false);
        CurrentBookingHandler.SetActive(false);
        TripInProgressBookingHandler.SetActive(false);
        OnRideBookingHandler.SetActive(true);
    }

    void OnAcceptClicked()
    {
        if (currentTripId <= 0) return;

        // 🔥 SAVE TRIP ID FOR CHAT SYSTEM
        PlayerPrefs.SetInt("ActiveTripId", currentTripId);
        PlayerPrefs.Save();

        StartCoroutine(UpdateStatusCoroutine("ACCEPTED", ShowTripInProgress));
    }

    void OnDeclineClicked()
    {
        if (currentTripId <= 0) return;

        StartCoroutine(UpdateStatusCoroutine("DECLINED", () =>
        {
            currentTripId = -1;

            // ✅ REMOVE ACTIVE TRIP (NO CHAT)
            PlayerPrefs.DeleteKey("ActiveTripId");

            ResetUI();
        }));
    }

    void OnCancelTripClicked()
    {
        if (currentTripId <= 0) return;

        StartCoroutine(UpdateStatusCoroutine("CANCELLED", () =>
        {
            currentTripId = -1;

            // ✅ REMOVE ACTIVE TRIP
            PlayerPrefs.DeleteKey("ActiveTripId");

            ResetUI();
        }));
    }

    void OnArrivedClicked()
    {
        if (currentTripId <= 0) return;
        StartCoroutine(UpdateStatusCoroutine("ONRIDE", ShowOnRide));
    }

    void OnCompleteClicked()
    {
        if (currentTripId <= 0) return;

        int completedId = currentTripId;

        StartCoroutine(UpdateStatusCoroutine("COMPLETED", () =>
        {
            lastCompletedTripId = completedId;
            currentTripId = -1;

            // 🔥 CLEAR CHAT SESSION
            PlayerPrefs.DeleteKey("ActiveTripId");

            ResetUI();
        }));
    }

    IEnumerator UpdateStatusCoroutine(string status, System.Action onSuccess)
    {
        ShowLoading();

        WWWForm form = new WWWForm();
        form.AddField("trip_id", currentTripId);
        form.AddField("driver_username", driverUsername);
        form.AddField("status", status);

        using (UnityWebRequest www = UnityWebRequest.Post(UPDATE_TRIP_URL, form))
        {
            yield return www.SendWebRequest();
        }

        HideLoading();
        onSuccess?.Invoke();
    }

    void ShowLoading()
    {
        Loading.SetActive(true);
        rotationCoroutine = StartCoroutine(Rotate());
    }

    void HideLoading()
    {
        if (rotationCoroutine != null)
            StopCoroutine(rotationCoroutine);

        Loading.SetActive(false);
        RotatingImage.transform.localRotation = Quaternion.identity;
    }

    IEnumerator Rotate()
    {
        while (true)
        {
            RotatingImage.transform.Rotate(0, 0, -ROTATION_SPEED * Time.deltaTime);
            yield return null;
        }
    }
    IEnumerator VibratePattern()
    {
        Handheld.Vibrate();
        yield return new WaitForSeconds(0.2f);
        Handheld.Vibrate();
        yield return new WaitForSeconds(0.2f);
        Handheld.Vibrate();
    }

    IEnumerator UpdateLastSeen()
    {
        WWWForm form = new WWWForm();

        form.AddField("username", driverUsername);

        using (UnityWebRequest www = UnityWebRequest.Post(UPDATE_LAST_SEEN_URL, form))
        {
            yield return www.SendWebRequest();

            if (www.result != UnityWebRequest.Result.Success)
            {
                Debug.Log("LastSeen Error: " + www.error);
            }
            else
            {
                Debug.Log("LastSeen Updated: " + driverUsername);
            }
        }
    }

    void CallUpdateLastSeen()
    {
        StartCoroutine(UpdateLastSeen());
    }
}

[System.Serializable]
public class TripResponse
{
    public string status;
    public int trip_id;
    public string passenger_name;
    public string passenger_count;
    public string pickup;
    public string destination;
    public string date_time_requested;
    public string trip_status;
}

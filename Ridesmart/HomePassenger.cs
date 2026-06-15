using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using TMPro; // Required for TextMeshPro support
using UnityEngine.SceneManagement;

public class DashboardBookingPassenger : MonoBehaviour
{
    // Start is called before the first frame update
    public TMP_Text WelcomeNameBooking;
    public Button toBookBTN;
    public Button toRoutesBTN;
    public Button toTripHistoryBTN;
    public Button toComplaintBTN;

    public Button toBookingBTN;
    public Button toInboxBTN;
    public Button toProfileBTN;
    void Start()
    {
        string firstname = PassengerSession.fullName.Split(' ')[0];
        WelcomeNameBooking.text = "Hello, " + firstname + "!";

        toBookBTN.onClick.AddListener(onClickedBookButton);
        toRoutesBTN.onClick.AddListener(onClickedRoutesButton);
        toTripHistoryBTN.onClick.AddListener(onClickedTripHistoryButton);
        toComplaintBTN.onClick.AddListener(onClickedComplaintButton);

        toBookingBTN.onClick.AddListener(onClickedBookingButton);
        toProfileBTN.onClick.AddListener(onClickedProfilebutton);
        toInboxBTN.onClick.AddListener(onClickedInboxButton);
    }

    // Update is called once per frame
    void Update()
    {

    }

    void onClickedProfilebutton()
    {
        SceneManager.LoadScene("PassengerProfileScene");
    }

    void onClickedInboxButton()
    {
        SceneManager.LoadScene("PassengerInboxScene");
    }

    void onClickedComplaintButton()
    {
        SceneManager.LoadScene("Complaint");
    }

    void onClickedBookingButton()
    {
        SceneManager.LoadScene("BookingScene");
    }

    void onClickedBookButton()
    {
        SceneManager.LoadScene("BookScene");
    }
    void onClickedTripHistoryButton()
    {
        SceneManager.LoadScene("TripHistory");
    }

    void onClickedRoutesButton()
    {
        SceneManager.LoadScene("Routes");
    }
}

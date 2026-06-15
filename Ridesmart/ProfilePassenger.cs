using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI;
using TMPro;
using UnityEngine.SceneManagement;

public class ProfilePassenger : MonoBehaviour
{
    public Button toHomeBTN;
    public Button toBookingBTN;
    public Button toInboxBTN;

    public TMP_Text NameProfile;

    void Start()
    {
        // Get full name from logged-in session
        NameProfile.text = PassengerSession.fullName;

        toHomeBTN.onClick.AddListener(onClickedtoHomeButton);
        toBookingBTN.onClick.AddListener(onClickbookingButton);
        toInboxBTN.onClick.AddListener(onClickedInboxButton);
    }

    void onClickedtoHomeButton()
    {
        SceneManager.LoadScene("PassengerHomeScene");
    }

    void onClickbookingButton()
    {
        SceneManager.LoadScene("BookingScene");
    }

    void onClickedInboxButton()
    {
        SceneManager.LoadScene("PassengerInboxScene");
    }
}
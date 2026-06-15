using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using TMPro; // Required for TextMeshPro support
using UnityEngine.SceneManagement;

public class HomePassenger : MonoBehaviour
{
    // Start is called before the first frame update
    public TMP_Text WelcomeNameBooking;
    public Button toProfileBTN;
    
    void Start()
    {
        // Retrieve the saved first name from PlayerPrefs
        string firstName = PlayerPrefs.GetString("SavedFirstName", "Passenger");
        
        // Display the first name in the UI
        WelcomeNameBooking.text = "Hello, " + firstName + "!";
        toProfileBTN.onClick.AddListener(onClickedProfilebutton);
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    void onClickedProfilebutton(){
        SceneManager.LoadScene("PassengerProfileScene");
    }
}

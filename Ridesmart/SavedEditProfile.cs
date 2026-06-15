using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using TMPro; // Required for TextMeshPro support
public class SavedEditProfile : MonoBehaviour
{
    public TMP_Text NameProfileE;
    // Start is called before the first frame update
    void Start()
    {
        
        // Retrieve the saved last name and first name from PlayerPrefs
        string firstnameE = PlayerPrefs.GetString("SavedFirstNameE", "PassengerEdit");
        string middlenameE = PlayerPrefs.GetString("SavedMiddleNameE", "PassengerEdit");
        string lastnameE = PlayerPrefs.GetString("SavedLastNameE", "PassengerEdit");

        NameProfileE.text = firstnameE + " " + middlenameE + " " +lastnameE;
    }

    // Update is called once per frame
    void Update()
    {
        
    }
}

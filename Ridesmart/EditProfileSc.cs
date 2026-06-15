using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using TMPro; // Required for TextMeshPro support
using UnityEngine.SceneManagement;

public class EditProfileSc : MonoBehaviour
{
    public TMP_InputField FirstNameE;
    public TMP_InputField MiddleNameE;
    public TMP_InputField LastNameE;
    public TMP_InputField PasswordE;
    public Button SaveButton;
    public Button CancelButton;
    public Text GeneralErrorText;
    public TMP_InputField passwordField;
    void Start()
    {
        if (passwordField != null)
        {
            passwordField.contentType = TMP_InputField.ContentType.Password;
            passwordField.asteriskChar = '•'; // Change '*' to '•'
            passwordField.ForceLabelUpdate(); // Refresh input field UI
        }

        SaveButton.onClick.AddListener(onClickedSavedButton);
        GeneralErrorText.text = "";
    }

    public bool ValidateSignUp()
    {

        string firstName = FirstNameE.text;
        string middleName = MiddleNameE.text;
        string lastName = LastNameE.text;
        string password = PasswordE.text;

        GeneralErrorText.text = "";

        if (string.IsNullOrEmpty(firstName) || string.IsNullOrEmpty(middleName) ||
            string.IsNullOrEmpty(lastName) || string.IsNullOrEmpty(password))
        {
            GeneralErrorText.text = "All fields are required!";
            return false;
        }

        return true;
    }

    public void CompleteSignUpE()
    {
        // Store user data in PlayerPrefs (TEMPORARY for testing) 
        PlayerPrefs.SetString("SavedPasswordE", PasswordE.text);
        PlayerPrefs.SetString("SavedFirstNameE", FirstNameE.text); // Store first name
        PlayerPrefs.SetString("SavedMiddleNameE", MiddleNameE.text);
        PlayerPrefs.SetString("SavedLastNameE", LastNameE.text); // store last name
        PlayerPrefs.Save(); // Make sure data is saved

        Debug.Log("User first name: " + PlayerPrefs.GetString("SavedFirstName"));
        Debug.Log("User last name: " + PlayerPrefs.GetString("SavedLastName"));
        //Debug.Log("Password length: " + PlayerPrefs.GetString("SavedPassword").Length);
    }

    void Update()
    {

    }

    public void onClickedSavedButton()
    {
        if (ValidateSignUp())
        {
            CompleteSignUpE();
            SceneManager.LoadScene("PassengerProfileScene"); // Replace with your actual scene name
        }
    }
}

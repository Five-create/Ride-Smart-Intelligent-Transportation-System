using UnityEngine;
using UnityEngine.UI;   // Required for UI components
using UnityEngine.SceneManagement;  // Required for scene switching

public class SignUpToPassengerLogin : MonoBehaviour
{   
    public Button SignUpToPassengerLoginBtn;  // Reference to the UI Button

    void Start()
    {
        
        SignUpToPassengerLoginBtn.onClick.AddListener(OnPassengersSignUpToLogiButtonClicked);
        
    }

    void OnPassengersSignUpToLogiButtonClicked()
    {
        SceneManager.LoadScene("PassengerLoginScene"); 
    }
}

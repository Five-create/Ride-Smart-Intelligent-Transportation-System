using UnityEngine;
using UnityEngine.UI;   // Required for UI components
using UnityEngine.SceneManagement;  // Required for scene switching

public class PassengerButton : MonoBehaviour
{
    public Button PassengersButton;  // Reference to the UI Button

    void Start()
    {
        
            PassengersButton.onClick.AddListener(OnPassengersButtonClicked);
        
    }

    void OnPassengersButtonClicked()
    {
        SceneManager.LoadScene("PassengerLoginScene");  // Replace "DriverScene" with the actual scene name
    }
}

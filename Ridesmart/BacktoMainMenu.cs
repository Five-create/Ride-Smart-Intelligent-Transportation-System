using UnityEngine;
using UnityEngine.UI;   // Required for UI components
using UnityEngine.SceneManagement;  // Required for scene switching

public class BacktoMainMenu : MonoBehaviour
{
    public Button DriverButton;  // Reference to the UI Button
    void Start()
    {
        DriverButton.onClick.AddListener(OnDriverButtonClicked);
    }

    void OnDriverButtonClicked()
    {
        SceneManager.LoadScene("MainScene");
    }
}

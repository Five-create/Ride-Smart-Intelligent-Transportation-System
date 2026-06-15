using UnityEngine;
using UnityEngine.UI;   
using UnityEngine.SceneManagement;  

public class DriversButton : MonoBehaviour
{
    public Button DriverButton;  
    void Start()
    {
            DriverButton.onClick.AddListener(OnDriverButtonClicked);
    }

    void OnDriverButtonClicked()
    {
        SceneManager.LoadScene("DriverLoginScene");  
    }
}

using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.SceneManagement;  // Required for scene switching
using UnityEngine.UI; // Required for UI components
public class BackToLogin : MonoBehaviour
{
    // Start is called before the first frame update
    public Button BackToLoginButton;
    void Start()
    {
        BackToLoginButton.onClick.AddListener(OnClickedBackToLogin);
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    void OnClickedBackToLogin(){
        SceneManager.LoadScene("PassengerLoginScene");
    }
}

using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.SceneManagement;
using UnityEngine.UI; // Required for UI components

public class LogoutButtonPassenger : MonoBehaviour
{
    public Button LogoutBtnPassenger;
    // Start is called before the first frame update
    void Start()
    {
        LogoutBtnPassenger.onClick.AddListener(OnClickedLogout);
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    void OnClickedLogout(){
        SceneManager.LoadScene("PassengerLoginScene");
    }
}

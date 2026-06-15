using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using UnityEngine.SceneManagement;

public class BacktoProfileScene : MonoBehaviour
{
    public Button BacktoProfilebtn;
    void Start()
    {
        BacktoProfilebtn.onClick.AddListener(OnClickedBacktoprofileBtn);
    }

    // Update is called once per frame
    void Update()
    {

    }

    void OnClickedBacktoprofileBtn()
    {
        SceneManager.LoadScene("PassengerProfileScene");
    }
}

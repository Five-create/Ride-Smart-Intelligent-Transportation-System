using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.SceneManagement;  // Required for scene switching
using UnityEngine.UI; // Required for UI components

public class BackToMainMenu : MonoBehaviour
{
    public Button BackToMainMenuu;
    
    // Start is called before the first frame update
    void Start()
    {
        BackToMainMenuu.onClick.AddListener(onClickedBacktoMainMenu);
    }

    // Update is called once per frame
    void Update()
    {

    }

    void onClickedBacktoMainMenu()
    {
        SceneManager.LoadScene("MainScene");
    }
}

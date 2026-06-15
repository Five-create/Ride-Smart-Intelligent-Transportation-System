using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using TMPro; // Required for TextMeshPro support
public class NewBehaviourScript : MonoBehaviour
{
    public Button MainSettingsbtn;
    public GameObject SettingsPanel;
    public Button returnbtn;
    // Start is called before the first frame update
    void Start()
    {   
        
        SettingsPanel.SetActive(false);

        // Add listeners to buttons
        MainSettingsbtn.onClick.AddListener(MainSettingsbtnOnClicked);
        returnbtn.onClick.AddListener(returnbtnOnClicked);
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    void MainSettingsbtnOnClicked()
    {
        SettingsPanel.SetActive(true);
    }

    void returnbtnOnClicked()
    {
        SettingsPanel.SetActive(false);
    }
}

using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI;   // Required for UI components
using UnityEngine.SceneManagement;  // Required for scene switching

public class LoginToSignUpPassenger : MonoBehaviour
{
    // Start is called before the first frame update
    public Button LoginToSignUpPassengerBtn;
    void Start()
    {
        LoginToSignUpPassengerBtn.onClick.AddListener(onClickedSignUpPassengerScene);
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    void onClickedSignUpPassengerScene(){
        SceneManager.LoadScene("SignUpPassengerScene");
    }


}

using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI; // Required for UI components
using UnityEngine.SceneManagement;
public class ToEditProfile : MonoBehaviour
{
    public Button toEditProfilebtn;
    // Start is called before the first frame update
    void Start()
    {
        toEditProfilebtn.onClick.AddListener(OnClickedProfilebtn);
    }
    // Update is called once per frame
    void Update()
    {
    }

    void OnClickedProfilebtn()
    {
        SceneManager.LoadScene("EditProfileScene");
    }
    
}

using System.Collections;
using System.Collections.Generic;
using UnityEngine;
using UnityEngine.UI;

public class PasswordFieldCustomizer : MonoBehaviour
{
    public InputField passwordField; // Drag your InputField here

    void Start()
    {
        if (passwordField != null)
        {
            passwordField.contentType = InputField.ContentType.Password; // Set input type to Password
            passwordField.asteriskChar = '•'; // Change '*' to '•'
            passwordField.ForceLabelUpdate(); // Refresh input field UI
        }
    }
}

using UnityEngine;
using UnityEngine.UI;   // Required for UI components
using UnityEngine.SceneManagement;  // Required for scene switching
public class BottomScriptProfile : MonoBehaviour
{
    public Button ToBookingButton;
    public Button ToInboxButton;
    // Start is called before the first frame update
    void Start()
    {
        ToInboxButton.onClick.AddListener(OnInboxButtonClicked);
        ToBookingButton.onClick.AddListener(ToBookingButtonClicked);
    }

    // Update is called once per frame
    void Update()
    {

    }

    void ToBookingButtonClicked()
    {
        SceneManager.LoadScene("Booking");
    }

    void OnInboxButtonClicked()
    {
        SceneManager.LoadScene("Inbox");
    }
}

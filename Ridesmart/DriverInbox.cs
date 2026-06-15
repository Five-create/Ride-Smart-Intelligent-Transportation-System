using System.Collections;
using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using TMPro;
using UnityEngine.Networking;

public class DriverInbox : MonoBehaviour
{
    public Button BackButton;
    public GameObject NoMessagePhoto;
    public GameObject chatUI;
    public Transform content;
    public GameObject messagePrefab;
    public TMP_InputField inputField;

    private string SEND_URL = "https://ridemsart.online/send_message.php";
    private string GET_URL = "https://ridemsart.online/get_messages.php";

    private int tripId;
    private string driverUsername;
    private int lastMessageId = 0;

    void Start()
    {
        BackButton.onClick.AddListener(() => SceneManager.LoadScene("Booking"));

        tripId = PlayerPrefs.GetInt("ActiveTripId", -1);
        driverUsername = PlayerPrefs.GetString("DriverUsername", "driver");

        if (tripId == -1)
        {
            NoMessagePhoto.SetActive(true);
            chatUI.SetActive(false);
            return;
        }

        NoMessagePhoto.SetActive(false);
        chatUI.SetActive(true);

        StartCoroutine(FetchMessages());
        InvokeRepeating(nameof(RefreshMessages), 1f, 2f);
    }

    void RefreshMessages()
    {
        StartCoroutine(FetchMessages());
    }

    public void SendMessage()
    {
        if (string.IsNullOrEmpty(inputField.text)) return;

        string msg = inputField.text;

        // ✅ Show instantly
        AddMessage(msg, true);

        StartCoroutine(SendMessageToServer(msg));

        inputField.text = "";
    }

    IEnumerator SendMessageToServer(string msg)
    {
        WWWForm form = new WWWForm();
        form.AddField("trip_id", tripId);
        form.AddField("sender", driverUsername);
        form.AddField("message", msg);

        using (UnityWebRequest www = UnityWebRequest.Post(SEND_URL, form))
        {
            yield return www.SendWebRequest();
        }
    }

    IEnumerator FetchMessages()
    {
        string url = GET_URL + "?trip_id=" + tripId + "&last_id=" + lastMessageId;

        using (UnityWebRequest www = UnityWebRequest.Get(url))
        {
            yield return www.SendWebRequest();

            if (www.result != UnityWebRequest.Result.Success)
                yield break;

            string json = www.downloadHandler.text;

            if (string.IsNullOrEmpty(json) || json == "[]")
                yield break;

            MessageArray wrapper = JsonUtility.FromJson<MessageArray>("{\"array\":" + json + "}");

            if (wrapper == null || wrapper.array == null)
                yield break;

            foreach (Message m in wrapper.array)
            {
                // 🔥 SKIP if already processed
                if (m.id <= lastMessageId)
                    continue;

                bool isDriver = m.sender == driverUsername;

                // 🔥 PREVENT duplicate of own instant message
                if (isDriver)
                {
                    lastMessageId = m.id;
                    continue;
                }

                AddMessage(m.message, isDriver);

                lastMessageId = m.id;
            }
        }
    }

    void AddMessage(string message, bool isDriver)
    {
        GameObject msg = Instantiate(messagePrefab, content);

        TMP_Text text = msg.GetComponentInChildren<TMP_Text>();
        text.text = message;

        Transform bubble = msg.transform.Find("Bubble");
        Transform spacer = msg.transform.Find("Spacer");

        if (bubble == null || spacer == null || text == null)
        {
            Debug.LogError("Prefab setup is wrong!");
            return;
        }

        if (isDriver)
        {
            spacer.SetAsFirstSibling();
            bubble.SetAsLastSibling();
            bubble.GetComponent<Image>().color = Color.yellow;
            text.alignment = TextAlignmentOptions.MidlineRight;
        }
        else
        {
            bubble.SetAsFirstSibling();
            spacer.SetAsLastSibling();
            bubble.GetComponent<Image>().color = Color.gray;
            text.alignment = TextAlignmentOptions.MidlineLeft;
        }

        Canvas.ForceUpdateCanvases();
        content.GetComponentInParent<ScrollRect>().verticalNormalizedPosition = 0f;
    }
}

[System.Serializable]
public class Message
{
    public int id;
    public string sender;
    public string message;
}

[System.Serializable]
public class MessageArray
{
    public Message[] array;
}
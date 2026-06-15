using System.Collections;
using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using TMPro;
using UnityEngine.Networking;

public class PassengerInbox : MonoBehaviour
{
    public Button inboxBackButton;
    public GameObject NoMessagePhoto;
    public GameObject chatUI;

    public Transform content;
    public GameObject messagePrefab;

    public TMP_InputField chatInput;
    public Button sendButton;

    private string SEND_URL = "https://ridemsart.online/send_message.php";
    private string GET_URL = "https://ridemsart.online/get_messages.php";

    private int tripId;
    private string passengerName;
    private int lastMessageId = 0;

    void Start()
    {
        inboxBackButton.onClick.AddListener(() => SceneManager.LoadScene("PassengerHomeScene"));
        sendButton.onClick.AddListener(SendMessage);

        tripId = PlayerPrefs.GetInt("ActiveTripId", -1);
        passengerName = PlayerPrefs.GetString("PassengerFullName", "passenger");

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

    void SendMessage()
    {
        if (string.IsNullOrWhiteSpace(chatInput.text)) return;

        string msg = chatInput.text;

        StartCoroutine(SendMessageToServer(msg));

        chatInput.text = "";
    }

    IEnumerator SendMessageToServer(string msg)
    {
        WWWForm form = new WWWForm();
        form.AddField("trip_id", tripId);
        form.AddField("sender", passengerName);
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
                bool isSender = m.sender == passengerName;

                CreateMessage(m.message, isSender);

                if (m.id > lastMessageId)
                    lastMessageId = m.id;
            }
        }
    }

    void CreateMessage(string message, bool isSender)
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

        if (isSender)
        {
            spacer.SetAsFirstSibling();
            bubble.SetAsLastSibling();
            bubble.GetComponent<Image>().color = new Color32(255, 221, 0, 255);
            text.alignment = TextAlignmentOptions.MidlineRight;
        }
        else
        {
            bubble.SetAsFirstSibling();
            spacer.SetAsLastSibling();
            bubble.GetComponent<Image>().color = new Color32(178, 175, 175, 255);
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
using System.Collections;
using UnityEngine;
using Mapbox.Unity.Map;
using Mapbox.Utils;
using UnityEngine.Networking;
using TMPro;
using SimpleJSON;
using UnityEngine.SceneManagement;
using UnityEngine.UI;

public class DriverScript : MonoBehaviour
{
    [Header("Map & Markers")]
    public AbstractMap map;
    public GameObject driverMarker;
    public GameObject passengerMarker;
    public LineRenderer lineRenderer;

    [Header("UI")]
    public Button BackButton;
    public TextMeshProUGUI DistanceText;
    public TextMeshProUGUI ETAText;

    [Header("Settings")]
    public string backendUrl = "https://ridemsart.online/ridesmart_api.php";
    public string driverName = "Driver1";
    public string mapboxToken = "pk.eyJ1IjoiZml2ZTUiLCJhIjoiY21uaXg1Z211MGhuNjJvc21ud3MwdGduZyJ9.yx6qQ0qNL2cZVs0ok2XfqQ";
    public float markerHeight = 2f;
    public float updateInterval = 0.5f;

    void Start()
    {
        BackButton.onClick.AddListener(OnBack);
        StartCoroutine(UpdateLoop());
    }

    void OnBack() => SceneManager.LoadScene("Booking");

    IEnumerator UpdateLoop()
    {
        while (true)
        {
            float lat, lon;

#if UNITY_EDITOR
            lat = 10.9565f;
            lon = 123.3105f;
#else
            if (!Input.location.isEnabledByUser)
            {
                yield return new WaitForSeconds(updateInterval);
                continue;
            }

            if (Input.location.status != LocationServiceStatus.Running)
                Input.location.Start();

            lat = Input.location.lastData.latitude;
            lon = Input.location.lastData.longitude;
#endif

            // Update driver marker
            Vector3 dPos = map.GeoToWorldPosition(new Vector2d(lat, lon), true);
            dPos.y = markerHeight;
            driverMarker.transform.position = dPos;

            // Send driver location
            UnityWebRequest sendReq = UnityWebRequest.Get($"{backendUrl}?type=update_driver&lat={lat}&lon={lon}&name={driverName}");
            yield return sendReq.SendWebRequest();

            // Get passenger location
            UnityWebRequest getReq = UnityWebRequest.Get($"{backendUrl}?type=get_passenger");
            yield return getReq.SendWebRequest();

            if (getReq.result == UnityWebRequest.Result.Success)
            {
                var json = JSON.Parse(getReq.downloadHandler.text);
                if (json["lat"] != null && json["lon"] != null)
                {
                    float pLat = float.Parse(json["lat"]);
                    float pLon = float.Parse(json["lon"]);

                    Vector3 pPos = map.GeoToWorldPosition(new Vector2d(pLat, pLon), true);
                    pPos.y = markerHeight;
                    passengerMarker.transform.position = pPos;

                    StartCoroutine(DrawRoute(lat, lon, pLat, pLon));
                }
            }

            yield return new WaitForSeconds(updateInterval);
        }
    }

    IEnumerator DrawRoute(float dLat, float dLon, float pLat, float pLon)
    {
        string url = $"https://api.mapbox.com/directions/v5/mapbox/driving/{dLon},{dLat};{pLon},{pLat}?geometries=geojson&access_token={mapboxToken}";
        UnityWebRequest www = UnityWebRequest.Get(url);
        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success) yield break;

        var json = JSON.Parse(www.downloadHandler.text);
        var coords = json["routes"][0]["geometry"]["coordinates"];

        lineRenderer.positionCount = coords.Count;

        for (int i = 0; i < coords.Count; i++)
        {
            double lon = coords[i][0];
            double lat = coords[i][1];
            Vector3 pos = map.GeoToWorldPosition(new Vector2d(lat, lon), true);
            pos.y = markerHeight;
            lineRenderer.SetPosition(i, pos);
        }

        float distance = json["routes"][0]["distance"];
        float duration = json["routes"][0]["duration"];

        DistanceText.text = $"Distance: {distance:F0} m";
        ETAText.text = $"ETA: {Mathf.Ceil(duration / 60f)} min";
    }
}
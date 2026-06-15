using UnityEngine;
using Mapbox.Unity.Map;
using Mapbox.Utils;

public class MapDrag : MonoBehaviour
{
    public AbstractMap map;
    public float dragSpeed = 0.0005f;

    private Vector2 lastTouchPosition;
    private bool isDragging = false;

    void Update()
    {
        if (Input.touchCount == 1)
        {
            Touch touch = Input.GetTouch(0);

            if (touch.phase == TouchPhase.Began)
            {
                lastTouchPosition = touch.position;
                isDragging = true;
            }
            else if (touch.phase == TouchPhase.Moved && isDragging)
            {
                Vector2 delta = touch.position - lastTouchPosition;

                Vector2d center = map.CenterLatitudeLongitude;

                center.x -= delta.y * dragSpeed;
                center.y -= delta.x * dragSpeed;

                map.UpdateMap(center, map.Zoom);

                lastTouchPosition = touch.position;
            }
            else if (touch.phase == TouchPhase.Ended)
            {
                isDragging = false;
            }
        }
    }
}
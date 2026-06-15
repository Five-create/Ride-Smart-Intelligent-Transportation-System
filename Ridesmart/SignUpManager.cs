using UnityEngine.Networking;
using System.Collections;
using System.Text.RegularExpressions;
using UnityEngine;
using UnityEngine.UI;
using UnityEngine.SceneManagement;
using TMPro;

public class SignUpManager : MonoBehaviour
{
    // Error labels (TextMeshPro)
    public TMP_Text PasswordErrorText;
    public TMP_Text ConfirmPasswordErrorText;
    public TMP_Text GeneralErrorText;

    // Step 1 fields
    public InputField FirstName;
    public InputField MiddleName;
    public InputField LastName;
    public InputField Username;

    // Step 2 fields
    public InputField ContactNumber;
    public InputField EmailAddress;
    public InputField Gender;
    public InputField Age;

    //step 3 email otp
    public InputField EmailOtp;
    public Button VerifyOtpButton;
    public Button ResendOtpButton;
    public TMP_Text OtpTimerText; //120 seconds

    // Step 4 fields (password)
    public InputField Password;
    public InputField ConfirmPassword;

    // UI controls
    public GameObject SignUpText;        // header/title area (optional)
    public GameObject DoneImage;         // should contain a RawImage component
    public Button BackToLoginButton;     // final "Back to Login" after success
    public Button NextButton;            // shared Next (Step 1 -> 2, Step 2 -> 3)
    public Button SignupButton;          // final signup button (Step 3)
    public Button BackButton;            // "Back" to previous step (Step 2 & 3)

    // internal
    private int currentStep = 1; // 1,2,3,4
    private RawImage doneRawImage;

    void Start()
    {
        // Grab the RawImage component if DoneImage provided
        if (DoneImage != null)
        {
            doneRawImage = DoneImage.GetComponent<RawImage>();
            if (doneRawImage != null) doneRawImage.enabled = false;
        }

        // Safety checks (warn if something not assigned)
        CheckReferences();

        // Wire up button listeners (if assigned)
        if (NextButton != null) NextButton.onClick.AddListener(OnNextClicked);
        if (SignupButton != null) SignupButton.onClick.AddListener(OnSignupClicked);
        if (BackButton != null) BackButton.onClick.AddListener(OnBackClicked);
        if (BackToLoginButton != null) BackToLoginButton.onClick.AddListener(LoadLoginScene);

        // Start on step 1
        ShowStep(1);

        // Clear any leftover error text
        ClearErrorTexts();
    }

    void OnDestroy()
    {
        // Remove listeners to avoid memory leaks
        if (NextButton != null) NextButton.onClick.RemoveListener(OnNextClicked);
        if (SignupButton != null) SignupButton.onClick.RemoveListener(OnSignupClicked);
        if (BackButton != null) BackButton.onClick.RemoveListener(OnBackClicked);
        if (BackToLoginButton != null) BackToLoginButton.onClick.RemoveListener(LoadLoginScene);
    }

    private void CheckReferences()
    {
        // Only warnings so you can still run in editor while wiring things
        if (FirstName == null || MiddleName == null || LastName == null || Username == null)
            Debug.LogWarning("SignUpManager: One or more Step 1 InputFields are not assigned.");

        if (ContactNumber == null || EmailAddress == null || Gender == null || Age == null)
            Debug.LogWarning("SignUpManager: One or more Step 2 InputFields are not assigned.");

        if (Password == null || ConfirmPassword == null)
            Debug.LogWarning("SignUpManager: Password fields are not assigned.");

        if (NextButton == null) Debug.LogWarning("SignUpManager: NextButton is not assigned.");
        if (SignupButton == null) Debug.LogWarning("SignUpManager: SignupButton is not assigned.");
        if (BackButton == null) Debug.LogWarning("SignUpManager: BackButton is not assigned.");
        if (BackToLoginButton == null) Debug.LogWarning("SignUpManager: BackToLoginButton is not assigned.");
    }

    // Centralized UI toggling based on step number
    private void ShowStep(int step)
    {
        currentStep = step;
        ClearErrorTexts();

        bool step1 = (step == 1);
        bool step2 = (step == 2);
        bool step3 = (step == 3); // EMAIL OTP
        bool step4 = (step == 4); // PASSWORD

        // STEP 1
        if (FirstName != null) FirstName.gameObject.SetActive(step1);
        if (MiddleName != null) MiddleName.gameObject.SetActive(step1);
        if (LastName != null) LastName.gameObject.SetActive(step1);
        if (Username != null) Username.gameObject.SetActive(step1);

        // STEP 2
        if (ContactNumber != null) ContactNumber.gameObject.SetActive(step2);
        if (EmailAddress != null) EmailAddress.gameObject.SetActive(step2);
        if (Gender != null) Gender.gameObject.SetActive(step2);
        if (Age != null) Age.gameObject.SetActive(step2);

        // STEP 3 (EMAIL OTP)
        if (EmailOtp != null) EmailOtp.gameObject.SetActive(step3);
        if (VerifyOtpButton != null) VerifyOtpButton.gameObject.SetActive(step3);
        if (ResendOtpButton != null) ResendOtpButton.gameObject.SetActive(step3);
        if (OtpTimerText != null) OtpTimerText.gameObject.SetActive(step3);

        // STEP 4 (PASSWORD)
        if (Password != null) Password.gameObject.SetActive(step4);
        if (ConfirmPassword != null) ConfirmPassword.gameObject.SetActive(step4);

        // BUTTONS
        if (NextButton != null) NextButton.gameObject.SetActive(step1 || step2);
        if (SignupButton != null) SignupButton.gameObject.SetActive(step4);
        if (BackButton != null) BackButton.gameObject.SetActive(step2 || step3 || step4);

        // Hide success UI
        if (BackToLoginButton != null) BackToLoginButton.gameObject.SetActive(false);
        if (doneRawImage != null) doneRawImage.enabled = false;

        if (SignUpText != null) SignUpText.SetActive(true);
    }

    // Next button handler
    public void OnNextClicked()
    {
        ClearErrorTexts();

        if (currentStep == 1)
        {
            if (!ValidateStep1())
            {
                if (GeneralErrorText != null)
                    GeneralErrorText.text = "Please fill up all fields.";
                return;
            }

            ShowStep(2);
            return;
        }

        if (currentStep == 2)
        {
            if (!ValidateStep2())
            {
                if (GeneralErrorText != null && string.IsNullOrEmpty(GeneralErrorText.text))
                    GeneralErrorText.text = "Please fill up all fields.";
                return;
            }

            StartCoroutine(SendOtp());
        }
    }

    // Back button handler
    public void OnBackClicked()
    {
        ClearErrorTexts();

        if (currentStep == 2)
        {
            ShowStep(1);
        }
        else if (currentStep == 3)
        {
            ShowStep(2);
        }
        else if (currentStep == 4)
        {
            ShowStep(3);
        }
    }

    public void OnVerifyOtpClicked()
    {
        StartCoroutine(VerifyOtp());
    }
    IEnumerator VerifyOtp()
    {
        string url = "https://ridemsart.online/verify_otp.php";

        WWWForm form = new WWWForm();
        form.AddField("email", EmailAddress.text.Trim());
        form.AddField("otp", EmailOtp.text.Trim());

        UnityWebRequest www = UnityWebRequest.Post(url, form);

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            GeneralErrorText.text = "Server error.";
            yield break;
        }

        string response = www.downloadHandler.text;

        if (response.Contains("OTP_VALID"))
        {
            ShowStep(4);
        }
        else
        {
            GeneralErrorText.text = "Invalid OTP.";
        }
    }
    IEnumerator SendOtp()
    {
        string url = "https://ridemsart.online/send_otp.php";

        WWWForm form = new WWWForm();
        form.AddField("email", EmailAddress.text.Trim());

        UnityWebRequest www = UnityWebRequest.Post(url, form);

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            Debug.Log("OTP ERROR: " + www.error);
            GeneralErrorText.text = "Server connection failed.";
            yield break;
        }

        string response = www.downloadHandler.text;

        Debug.Log("OTP RESPONSE: " + response);

        if (response.Contains("OTP_SENT"))
        {
            ShowStep(3);
        }
        else if (response.Contains("EMAIL_REGISTERED"))
        {
            GeneralErrorText.text = "This email is already registered.";
        }
        else
        {
            GeneralErrorText.text = "Failed to send OTP.";
        }
    }
    // Signup (final) handler
    public void OnSignupClicked()
    {
        ClearErrorTexts();

        if (!ValidateFinalPassword())
        {
            return;
        }

        CompleteSignUp();
    }

    // ---- Validations ----
    private bool ValidateStep1()
    {
        if (FirstName == null || MiddleName == null || LastName == null || Username == null) return false;

        if (string.IsNullOrWhiteSpace(FirstName.text)) return false;
        if (string.IsNullOrWhiteSpace(MiddleName.text)) return false;
        if (string.IsNullOrWhiteSpace(LastName.text)) return false;
        if (string.IsNullOrWhiteSpace(Username.text)) return false;

        return true;
    }

    private bool ValidateStep2()
    {
        if (ContactNumber == null || EmailAddress == null || Gender == null || Age == null) return false;

        string contact = ContactNumber.text?.Trim();
        string email = EmailAddress.text?.Trim();
        string gender = Gender.text?.Trim();
        string ageText = Age.text?.Trim();

        if (string.IsNullOrWhiteSpace(contact) ||
            string.IsNullOrWhiteSpace(email) ||
            string.IsNullOrWhiteSpace(gender) ||
            string.IsNullOrWhiteSpace(ageText))
        {
            return false;
        }

        // basic email check
        if (!IsValidEmail(email))
        {
            if (GeneralErrorText != null) GeneralErrorText.text = "Please enter a valid email address.";
            return false;
        }

        // age numeric check
        if (!int.TryParse(ageText, out int ageVal) || ageVal <= 0)
        {
            if (GeneralErrorText != null) GeneralErrorText.text = "Please enter a valid age number.";
            return false;
        }

        // contact digits check (allow optional leading +)
        if (!Regex.IsMatch(contact, @"^\+?\d+$"))
        {
            if (GeneralErrorText != null) GeneralErrorText.text = "Contact number should contain only digits (and optional +).";
            return false;
        }

        return true;
    }

    private bool ValidateFinalPassword()
    {
        if (Password == null || ConfirmPassword == null) return false;

        string pwd = Password.text ?? "";
        string cpwd = ConfirmPassword.text ?? "";

        if (string.IsNullOrEmpty(pwd))
        {
            if (PasswordErrorText != null) PasswordErrorText.text = "Password is required!";
            return false;
        }

        if (pwd.Length < 8)
        {
            if (PasswordErrorText != null) PasswordErrorText.text = "Password must be at least 8 characters!";
            return false;
        }

        if (pwd != cpwd)
        {
            if (ConfirmPasswordErrorText != null) ConfirmPasswordErrorText.text = "Passwords do not match!";
            return false;
        }

        return true;
    }

    private bool IsValidEmail(string email)
    {
        if (string.IsNullOrWhiteSpace(email)) return false;
        string pattern = @"^[^@\s]+@[^@\s]+\.[^@\s]+$";
        return Regex.IsMatch(email, pattern);
    }

    private void ClearErrorTexts()
    {
        if (PasswordErrorText != null) PasswordErrorText.text = "";
        if (ConfirmPasswordErrorText != null) ConfirmPasswordErrorText.text = "";
        if (GeneralErrorText != null) GeneralErrorText.text = "";
    }

    public void CompleteSignUp()
    {
        // Save login credentials locally for testing
        PlayerPrefs.SetString("SavedEmail", EmailAddress.text.Trim());
        PlayerPrefs.SetString("SavedPassword", Password.text);
        PlayerPrefs.Save();


        StartCoroutine(SendRegistration());
    }
    public void LoadLoginScene()
    {
        SceneManager.LoadScene("PassengerLoginScene");
    }
    IEnumerator SendRegistration()
    {
        string url = "https://ridemsart.online/register_passenger.php";

        WWWForm form = new WWWForm();

        form.AddField("username", Username.text.Trim());

        form.AddField("first_name", FirstName.text.Trim());
        form.AddField("middle_name", MiddleName.text.Trim());
        form.AddField("last_name", LastName.text.Trim());

        form.AddField("email", EmailAddress.text.Trim());
        form.AddField("contact_number", ContactNumber.text.Trim());
        form.AddField("password", Password.text);

        UnityWebRequest www = UnityWebRequest.Post(url, form);

        yield return www.SendWebRequest();

        if (www.result != UnityWebRequest.Result.Success)
        {
            Debug.Log("Server Error: " + www.error);
            GeneralErrorText.text = "Server connection failed.";
            yield break;
        }

        string response = www.downloadHandler.text;

        Debug.Log("SERVER RESPONSE: " + response);

        if (response.Contains("SUCCESS"))
        {
            PlayerPrefs.SetString("SavedFirstName", FirstName.text.Trim());
            PlayerPrefs.SetString("SavedMiddleName", MiddleName.text.Trim());
            PlayerPrefs.SetString("SavedLastName", LastName.text.Trim());

            PlayerPrefs.Save();

            ShowSuccessUI();
        }
        else if (response.Contains("USERNAME_EXISTS"))
        {
            GeneralErrorText.text = "Username already taken.";
        }
        else if (response.Contains("EMAIL_EXISTS"))
        {
            GeneralErrorText.text = "Email already registered.";
        }
        else if (response.Contains("NAME_EXISTS"))
        {
            GeneralErrorText.text = "This person is already registered.";
        }
        else
        {
            GeneralErrorText.text = "Registration failed.";
        }
    }

    void ShowSuccessUI()
    {
        if (FirstName != null) FirstName.gameObject.SetActive(false);
        if (MiddleName != null) MiddleName.gameObject.SetActive(false);
        if (LastName != null) LastName.gameObject.SetActive(false);
        if (Username != null) Username.gameObject.SetActive(false);

        if (ContactNumber != null) ContactNumber.gameObject.SetActive(false);
        if (EmailAddress != null) EmailAddress.gameObject.SetActive(false);
        if (Gender != null) Gender.gameObject.SetActive(false);
        if (Age != null) Age.gameObject.SetActive(false);

        if (Password != null) Password.gameObject.SetActive(false);
        if (ConfirmPassword != null) ConfirmPassword.gameObject.SetActive(false);

        if (NextButton != null) NextButton.gameObject.SetActive(false);
        if (SignupButton != null) SignupButton.gameObject.SetActive(false);
        if (BackButton != null) BackButton.gameObject.SetActive(false);

        if (SignUpText != null) SignUpText.SetActive(false);
        if (BackToLoginButton != null) BackToLoginButton.gameObject.SetActive(true);
        if (doneRawImage != null) doneRawImage.enabled = true;
    }

    // Optional: call this to clear saved PlayerPrefs (dev only)
    [ContextMenu("ClearSavedPrefs (DEV)")]
    private void ClearSavedPrefs()
    {
        PlayerPrefs.DeleteKey("SavedEmail");
        PlayerPrefs.DeleteKey("SavedPassword");
        PlayerPrefs.DeleteKey("SavedFirstName");
        PlayerPrefs.DeleteKey("SavedMiddleName");
        PlayerPrefs.DeleteKey("SavedLastName");
        Debug.Log("Deleted saved keys (SavedEmail, SavedPassword, etc.)");
    }

    // Unified validation wrapper for SignUpButtonHandler
    public bool ValidateSignUp()
    {
        // Validate all steps in sequence
        if (!ValidateStep1()) return false;
        if (!ValidateStep2()) return false;
        if (!ValidateFinalPassword()) return false;

        return true;
    }
}

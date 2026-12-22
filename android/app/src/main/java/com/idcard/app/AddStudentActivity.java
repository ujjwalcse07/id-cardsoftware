package com.idcard.app;

import android.Manifest;
import android.content.Intent;
import android.content.pm.PackageManager;
import android.graphics.Bitmap;
import android.os.Bundle;
import android.provider.MediaStore;
import android.util.Base64;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.result.ActivityResultLauncher;
import androidx.activity.result.contract.ActivityResultContracts;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;

import org.json.JSONObject;

import java.io.ByteArrayOutputStream;

public class AddStudentActivity extends AppCompatActivity {
    private EditText etName, etDob, etFather, etMother, etClass, etRoll, etMobile, etBlood, etAddress;
    private ImageView ivPhoto;
    private String photoBase64 = "";
    private int schoolId = 0;
    private int studentId = 0;
    private SessionManager session;

    private final ActivityResultLauncher<Intent> cameraLauncher = registerForActivityResult(
            new ActivityResultContracts.StartActivityForResult(),
            result -> {
                if (result.getResultCode() == RESULT_OK && result.getData() != null) {
                    Bundle extras = result.getData().getExtras();
                    Bitmap bitmap = (Bitmap) (extras != null ? extras.get("data") : null);
                    if (bitmap != null) {
                        ivPhoto.setImageBitmap(bitmap);
                        ByteArrayOutputStream baos = new ByteArrayOutputStream();
                        bitmap.compress(Bitmap.CompressFormat.JPEG, 85, baos);
                        photoBase64 = Base64.encodeToString(baos.toByteArray(), Base64.NO_WRAP);
                    }
                }
            }
    );

    private final ActivityResultLauncher<String> permLauncher = registerForActivityResult(
            new ActivityResultContracts.RequestPermission(),
            granted -> {
                if (granted) openCamera();
                else Toast.makeText(this, "Camera permission required", Toast.LENGTH_SHORT).show();
            }
    );

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_add_student);

        session = new SessionManager(this);
        schoolId = getIntent().getIntExtra("school_id", 0);
        studentId = getIntent().getIntExtra("student_id", 0);

        TextView tvTitle = findViewById(R.id.tvFormTitle);
        ivPhoto = findViewById(R.id.ivStudentPhoto);
        Button btnCamera = findViewById(R.id.btnOpenCamera);
        Button btnSave = findViewById(R.id.btnSaveStudent);

        etName = findViewById(R.id.etName);
        etDob = findViewById(R.id.etDob);
        etFather = findViewById(R.id.etFather);
        etMother = findViewById(R.id.etMother);
        etClass = findViewById(R.id.etClass);
        etRoll = findViewById(R.id.etRoll);
        etMobile = findViewById(R.id.etMobile);
        etBlood = findViewById(R.id.etBlood);
        etAddress = findViewById(R.id.etAddress);

        if (studentId > 0) {
            tvTitle.setText("Edit Student #" + studentId);
            etName.setText(getIntent().getStringExtra("name"));
            etDob.setText(toDisplayDob(getIntent().getStringExtra("dob")));
            etFather.setText(getIntent().getStringExtra("father_name"));
            etMother.setText(getIntent().getStringExtra("mother_name"));
            etClass.setText(getIntent().getStringExtra("class_section"));
            etRoll.setText(getIntent().getStringExtra("roll_number"));
            etMobile.setText(getIntent().getStringExtra("mobile"));
            etBlood.setText(getIntent().getStringExtra("blood_group"));
            etAddress.setText(getIntent().getStringExtra("address"));

            String photoPath = getIntent().getStringExtra("photo_path");
            if (photoPath != null && !photoPath.isEmpty()) {
                loadRemotePhoto(photoPath);
            }
        }

        etDob.setOnClickListener(v -> showDatePicker());

        btnCamera.setOnClickListener(v -> {
            if (ContextCompat.checkSelfPermission(this, Manifest.permission.CAMERA) == PackageManager.PERMISSION_GRANTED) {
                openCamera();
            } else {
                permLauncher.launch(Manifest.permission.CAMERA);
            }
        });

        btnSave.setOnClickListener(v -> saveStudent());
    }

    private void openCamera() {
        Intent intent = new Intent(MediaStore.ACTION_IMAGE_CAPTURE);
        cameraLauncher.launch(intent);
    }

    private void showDatePicker() {
        java.util.Calendar cal = java.util.Calendar.getInstance();
        new android.app.DatePickerDialog(this, (view, year, month, day) -> {
            String formatted = String.format(java.util.Locale.US, "%02d-%02d-%04d", day, month + 1, year);
            etDob.setText(formatted);
        }, cal.get(java.util.Calendar.YEAR) - 10, cal.get(java.util.Calendar.MONTH), cal.get(java.util.Calendar.DAY_OF_MONTH)).show();
    }

    private String toDisplayDob(String dbDob) {
        if (dbDob == null || dbDob.isEmpty() || dbDob.equals("null")) return "";
        String[] parts = dbDob.split("-");
        if (parts.length == 3 && parts[0].length() == 4) {
            return parts[2] + "-" + parts[1] + "-" + parts[0];
        }
        return dbDob;
    }

    private String toDbDob(String dispDob) {
        if (dispDob == null || dispDob.isEmpty()) return "";
        String[] parts = dispDob.split("-");
        if (parts.length == 3 && parts[2].length() == 4) {
            return parts[2] + "-" + parts[1] + "-" + parts[0];
        }
        return dispDob;
    }

    private void loadRemotePhoto(String photoPath) {
        if (photoPath.startsWith("data:image")) {
            try {
                String b64 = photoPath.substring(photoPath.indexOf(",") + 1);
                byte[] decoded = Base64.decode(b64, Base64.DEFAULT);
                Bitmap bmp = android.graphics.BitmapFactory.decodeByteArray(decoded, 0, decoded.length);
                if (bmp != null) ivPhoto.setImageBitmap(bmp);
            } catch (Exception ignored) {}
            return;
        }
        new Thread(() -> {
            try {
                String rootUrl = ApiClient.BASE_URL.replace("/api/", "/");
                java.net.URL url = new java.net.URL(rootUrl + photoPath);
                java.net.HttpURLConnection conn = (java.net.HttpURLConnection) url.openConnection();
                conn.setRequestProperty("User-Agent", "Mozilla/5.0");
                Bitmap bmp = android.graphics.BitmapFactory.decodeStream(conn.getInputStream());
                if (bmp != null) {
                    runOnUiThread(() -> ivPhoto.setImageBitmap(bmp));
                }
            } catch (Exception ignored) {}
        }).start();
    }

    private void saveStudent() {
        String name = etName.getText().toString().trim();
        String dob = etDob.getText().toString().trim();
        String father = etFather.getText().toString().trim();
        String mother = etMother.getText().toString().trim();
        String cls = etClass.getText().toString().trim();
        String roll = etRoll.getText().toString().trim();
        String mobile = etMobile.getText().toString().trim();
        String address = etAddress.getText().toString().trim();

        if (name.isEmpty() || dob.isEmpty() || father.isEmpty() || mother.isEmpty()
                || cls.isEmpty() || roll.isEmpty() || mobile.isEmpty() || address.isEmpty()) {
            Toast.makeText(this, "All fields except Blood Group are required!", Toast.LENGTH_SHORT).show();
            return;
        }
        if (studentId == 0 && photoBase64.isEmpty()) {
            Toast.makeText(this, "Please click student photo!", Toast.LENGTH_SHORT).show();
            return;
        }

        try {
            JSONObject body = new JSONObject();
            body.put("id", studentId);
            body.put("school_id", schoolId);
            body.put("operator_id", session.getUserId());
            body.put("name", name);
            body.put("dob", toDbDob(dob));
            body.put("father_name", father);
            body.put("mother_name", mother);
            body.put("class_section", cls);
            body.put("roll_number", roll);
            body.put("mobile", mobile);
            body.put("blood_group", etBlood.getText().toString().trim());
            body.put("address", address);
            if (!photoBase64.isEmpty()) {
                body.put("photo_base64", photoBase64);
            }

            ApiClient.post("students.php", body, new ApiClient.ApiCallback() {
                @Override
                public void onSuccess(JSONObject response) {
                    Toast.makeText(AddStudentActivity.this, response.optString("message", "Saved"), Toast.LENGTH_SHORT).show();
                    if (response.optBoolean("success", false)) {
                        finish();
                    }
                }

                @Override
                public void onError(String error) {
                    Toast.makeText(AddStudentActivity.this, "Error: " + error, Toast.LENGTH_SHORT).show();
                }
            });
        } catch (Exception e) {
            Toast.makeText(this, "Error: " + e.getMessage(), Toast.LENGTH_SHORT).show();
        }
    }
}

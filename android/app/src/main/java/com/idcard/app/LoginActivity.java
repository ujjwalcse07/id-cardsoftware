package com.idcard.app;

import android.content.Intent;
import android.os.Bundle;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import org.json.JSONObject;

import java.util.Random;

public class LoginActivity extends AppCompatActivity {
    private EditText etUsername, etPassword, etCaptcha;
    private TextView tvBadge, tvHeading, tvCaptchaQ, tvSwitchRole;
    private SessionManager session;
    private boolean isAdminMode = false;
    private int captchaAns = 0;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        session = new SessionManager(this);
        if (session.getUserId() > 0) {
            Class<?> target = "admin".equals(session.getUserRole()) ? AdminDashboardActivity.class : DashboardActivity.class;
            startActivity(new Intent(this, target));
            finish();
            return;
        }

        setContentView(R.layout.activity_login);
        etUsername = findViewById(R.id.etUsername);
        etPassword = findViewById(R.id.etPassword);
        etCaptcha = findViewById(R.id.etCaptcha);
        tvBadge = findViewById(R.id.tvLoginBadge);
        tvHeading = findViewById(R.id.tvLoginHeading);
        tvCaptchaQ = findViewById(R.id.tvCaptchaQuestion);
        tvSwitchRole = findViewById(R.id.tvSwitchRole);
        Button btnLogin = findViewById(R.id.btnLogin);

        generateCaptcha();

        tvSwitchRole.setOnClickListener(v -> {
            isAdminMode = !isAdminMode;
            tvBadge.setText(isAdminMode ? "ADMIN PORTAL" : "OPERATOR PORTAL");
            tvHeading.setText(isAdminMode ? "Sign in to Admin account" : "Sign in to Operator account");
            tvSwitchRole.setText(isAdminMode ? "🪪 Operator? Login here →" : "🔒 Admin? Login here →");
        });

        btnLogin.setOnClickListener(v -> doLogin());
    }

    private void generateCaptcha() {
        Random r = new Random();
        int a = r.nextInt(9) + 1;
        int b = r.nextInt(9) + 1;
        captchaAns = a + b;
        tvCaptchaQ.setText("Security Captcha: " + a + " + " + b + " = ?");
        etCaptcha.setText("");
    }

    private void doLogin() {
        String username = etUsername.getText().toString().trim();
        String password = etPassword.getText().toString();
        String capStr = etCaptcha.getText().toString().trim();

        if (username.isEmpty() || password.isEmpty() || capStr.isEmpty()) {
            Toast.makeText(this, "Fill username, password, and captcha", Toast.LENGTH_SHORT).show();
            return;
        }

        if (!capStr.equals(String.valueOf(captchaAns))) {
            Toast.makeText(this, "Wrong captcha answer!", Toast.LENGTH_SHORT).show();
            generateCaptcha();
            return;
        }

        try {
            JSONObject body = new JSONObject();
            body.put("username", username);
            body.put("password", password);

            ApiClient.post("login.php", body, new ApiClient.ApiCallback() {
                @Override
                public void onSuccess(JSONObject response) {
                    if (response.optBoolean("success", false)) {
                        JSONObject user = response.optJSONObject("user");
                        if (user != null) {
                            session.saveUser(
                                    user.optInt("id"),
                                    user.optString("name"),
                                    user.optString("role")
                            );
                            Class<?> target = "admin".equals(user.optString("role")) ? AdminDashboardActivity.class : DashboardActivity.class;
                            startActivity(new Intent(LoginActivity.this, target));
                            finish();
                        }
                    } else {
                        Toast.makeText(LoginActivity.this, response.optString("message", "Login failed"), Toast.LENGTH_SHORT).show();
                        generateCaptcha();
                    }
                }

                @Override
                public void onError(String error) {
                    Toast.makeText(LoginActivity.this, "Network error: " + error, Toast.LENGTH_SHORT).show();
                }
            });
        } catch (Exception e) {
            Toast.makeText(this, "Error: " + e.getMessage(), Toast.LENGTH_SHORT).show();
        }
    }
}

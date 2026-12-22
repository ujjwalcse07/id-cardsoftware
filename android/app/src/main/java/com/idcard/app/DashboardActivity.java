package com.idcard.app;

import android.content.Intent;
import android.os.Bundle;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import org.json.JSONArray;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.List;

public class DashboardActivity extends AppCompatActivity {
    private SessionManager session;
    private Spinner spinnerSchool;
    private TextView tvTodayCount;
    private final List<Integer> schoolIds = new ArrayList<>();
    private final List<String> schoolNames = new ArrayList<>();

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_dashboard);

        session = new SessionManager(this);
        TextView tvWelcome = findViewById(R.id.tvWelcome);
        String roleLabel = "admin".equals(session.getUserRole()) ? "Admin: " : "Operator: ";
        tvWelcome.setText(roleLabel + session.getUserName());

        spinnerSchool = findViewById(R.id.spinnerSchool);
        tvTodayCount = findViewById(R.id.tvTodayCount);
        Button btnAddStudent = findViewById(R.id.btnAddStudent);
        Button btnViewStudents = findViewById(R.id.btnViewStudents);
        Button btnLogout = findViewById(R.id.btnLogout);

        btnLogout.setOnClickListener(v -> {
            session.clear();
            startActivity(new Intent(this, LoginActivity.class));
            finish();
        });

        btnAddStudent.setOnClickListener(v -> {
            int pos = spinnerSchool.getSelectedItemPosition();
            if (pos <= 0 || pos >= schoolIds.size()) {
                Toast.makeText(this, "Please select a school first", Toast.LENGTH_SHORT).show();
                return;
            }
            Intent intent = new Intent(this, AddStudentActivity.class);
            intent.putExtra("school_id", schoolIds.get(pos));
            startActivity(intent);
        });

        btnViewStudents.setOnClickListener(v -> {
            int pos = spinnerSchool.getSelectedItemPosition();
            int schoolId = (pos > 0 && pos < schoolIds.size()) ? schoolIds.get(pos) : 0;
            Intent intent = new Intent(this, StudentListActivity.class);
            intent.putExtra("school_id", schoolId);
            startActivity(intent);
        });

        loadSchools();
    }

    @Override
    protected void onResume() {
        super.onResume();
        loadTodayCount();
    }

    private void loadSchools() {
        ApiClient.get("schools.php", new ApiClient.ApiCallback() {
            @Override
            public void onSuccess(JSONObject response) {
                schoolIds.clear();
                schoolNames.clear();
                schoolIds.add(0);
                schoolNames.add("-- Select School --");

                JSONArray arr = response.optJSONArray("schools");
                if (arr != null) {
                    for (int i = 0; i < arr.length(); i++) {
                        JSONObject s = arr.optJSONObject(i);
                        schoolIds.add(s.optInt("id"));
                        schoolNames.add(s.optString("name"));
                    }
                }
                ArrayAdapter<String> adapter = new ArrayAdapter<>(DashboardActivity.this,
                        android.R.layout.simple_spinner_item, schoolNames);
                adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
                spinnerSchool.setAdapter(adapter);
            }

            @Override
            public void onError(String error) {
                Toast.makeText(DashboardActivity.this, "Failed to load schools", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void loadTodayCount() {
        ApiClient.get("analytics.php?operator_id=" + session.getUserId(), new ApiClient.ApiCallback() {
            @Override
            public void onSuccess(JSONObject response) {
                if (response.optBoolean("success", false)) {
                    if ("admin".equals(session.getUserRole())) {
                        JSONArray opStats = response.optJSONArray("operator_stats");
                        int totalToday = 0;
                        if (opStats != null) {
                            for (int i = 0; i < opStats.length(); i++) {
                                totalToday += opStats.optJSONObject(i).optInt("today_entries", 0);
                            }
                        }
                        tvTodayCount.setText(String.valueOf(totalToday));
                    } else {
                        tvTodayCount.setText(String.valueOf(response.optInt("my_today_count", 0)));
                    }
                }
            }

            @Override
            public void onError(String error) { }
        });
    }
}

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
    private TextView tvTodayCount, tvTodayBreakdown, tvLast5Days;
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
        tvTodayBreakdown = findViewById(R.id.tvTodayBreakdown);
        tvLast5Days = findViewById(R.id.tvLast5Days);
        Button btnAddStudent = findViewById(R.id.btnAddStudent);
        Button btnViewStudents = findViewById(R.id.btnViewStudents);
        Button btnRefreshOp = findViewById(R.id.btnRefreshOp);
        Button btnLogout = findViewById(R.id.btnLogout);

        btnRefreshOp.setOnClickListener(v -> {
            loadSchools();
            loadTodayCount();
        });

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
                        int ver = response.optInt("my_today_verified", 0);
                        int pen = response.optInt("my_today_pending", 0);
                        tvTodayBreakdown.setText("Verified: " + ver + " | Pending: " + pen);

                        JSONArray days = response.optJSONArray("my_last_5_days");
                        StringBuilder sb = new StringBuilder();
                        if (days != null && days.length() > 0) {
                            sb.append("Last 5 Days:\n");
                            for (int i = 0; i < days.length(); i++) {
                                JSONObject d = days.optJSONObject(i);
                                sb.append(d.optString("entry_date"))
                                  .append(" → Total: ").append(d.optInt("total"))
                                  .append(" (V: ").append(d.optInt("verified"))
                                  .append(", P: ").append(d.optInt("pending")).append(")\n");
                            }
                        }
                        tvLast5Days.setText(sb.toString().trim());
                    }
                }
            }

            @Override
            public void onError(String error) { }
        });
    }
}

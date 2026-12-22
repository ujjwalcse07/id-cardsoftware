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

public class AdminDashboardActivity extends AppCompatActivity {
    private SessionManager session;
    private TextView tvTotalReg, tvTotalVer, tvAdminToday;
    private Spinner spinnerSchool;
    private final List<Integer> schoolIds = new ArrayList<>();
    private final List<String> schoolNames = new ArrayList<>();

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_admin_dashboard);

        session = new SessionManager(this);
        TextView tvWelcome = findViewById(R.id.tvAdminWelcome);
        tvWelcome.setText("Admin: " + session.getUserName());

        tvTotalReg = findViewById(R.id.tvTotalReg);
        tvTotalVer = findViewById(R.id.tvTotalVer);
        tvAdminToday = findViewById(R.id.tvAdminToday);
        spinnerSchool = findViewById(R.id.spinnerAdminSchool);

        Button btnLogout = findViewById(R.id.btnAdminLogout);
        Button btnView = findViewById(R.id.btnAdminViewStudents);
        Button btnAdd = findViewById(R.id.btnAdminAddStudent);
        Button btnRefresh = findViewById(R.id.btnAdminRefresh);

        btnLogout.setOnClickListener(v -> {
            session.clear();
            startActivity(new Intent(this, LoginActivity.class));
            finish();
        });

        btnView.setOnClickListener(v -> {
            int pos = spinnerSchool.getSelectedItemPosition();
            int schoolId = (pos > 0 && pos < schoolIds.size()) ? schoolIds.get(pos) : 0;
            Intent intent = new Intent(this, StudentListActivity.class);
            intent.putExtra("school_id", schoolId);
            startActivity(intent);
        });

        btnAdd.setOnClickListener(v -> {
            int pos = spinnerSchool.getSelectedItemPosition();
            if (pos <= 0 || pos >= schoolIds.size()) {
                Toast.makeText(this, "Please select a school first", Toast.LENGTH_SHORT).show();
                return;
            }
            Intent intent = new Intent(this, AddStudentActivity.class);
            intent.putExtra("school_id", schoolIds.get(pos));
            startActivity(intent);
        });

        btnRefresh.setOnClickListener(v -> {
            loadSchools();
            loadAnalytics();
        });

        loadSchools();
    }

    @Override
    protected void onResume() {
        super.onResume();
        loadAnalytics();
    }

    private void loadSchools() {
        ApiClient.get("schools.php", new ApiClient.ApiCallback() {
            @Override
            public void onSuccess(JSONObject response) {
                schoolIds.clear();
                schoolNames.clear();
                schoolIds.add(0);
                schoolNames.add("All Schools");
                JSONArray arr = response.optJSONArray("schools");
                if (arr != null) {
                    for (int i = 0; i < arr.length(); i++) {
                        JSONObject s = arr.optJSONObject(i);
                        schoolIds.add(s.optInt("id"));
                        schoolNames.add(s.optString("name"));
                    }
                }
                ArrayAdapter<String> adapter = new ArrayAdapter<>(AdminDashboardActivity.this,
                        android.R.layout.simple_spinner_item, schoolNames);
                adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
                spinnerSchool.setAdapter(adapter);
            }

            @Override
            public void onError(String error) { }
        });
    }

    private void loadAnalytics() {
        ApiClient.get("analytics.php", new ApiClient.ApiCallback() {
            @Override
            public void onSuccess(JSONObject response) {
                if (!response.optBoolean("success", false)) return;
                int reg = 0, ver = 0, today = 0;
                JSONArray ss = response.optJSONArray("school_stats");
                if (ss != null) {
                    for (int i = 0; i < ss.length(); i++) {
                        reg += ss.optJSONObject(i).optInt("total_registered", 0);
                        ver += ss.optJSONObject(i).optInt("total_verified", 0);
                    }
                }
                JSONArray os = response.optJSONArray("operator_stats");
                if (os != null) {
                    for (int i = 0; i < os.length(); i++) {
                        today += os.optJSONObject(i).optInt("today_entries", 0);
                    }
                }
                tvTotalReg.setText(String.valueOf(reg));
                tvTotalVer.setText(String.valueOf(ver));
                tvAdminToday.setText(String.valueOf(today));
            }

            @Override
            public void onError(String error) { }
        });
    }
}

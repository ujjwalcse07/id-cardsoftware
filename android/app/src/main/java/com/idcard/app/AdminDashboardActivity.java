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
    private TextView tvTotalReg, tvTotalVer, tvAdminToday, tvAdminSummary;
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
        tvAdminSummary = findViewById(R.id.tvAdminSummary);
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
                StringBuilder sb = new StringBuilder();
                JSONArray ss = response.optJSONArray("school_stats");
                if (ss != null) {
                    sb.append("SCHOOLS:\n");
                    for (int i = 0; i < ss.length(); i++) {
                        JSONObject s = ss.optJSONObject(i);
                        int r = s.optInt("total_registered", 0);
                        int v = s.optInt("total_verified", 0);
                        reg += r;
                        ver += v;
                        sb.append("• ").append(s.optString("name"))
                          .append(" (Reg: ").append(r).append(", Ver: ").append(v).append(")\n");
                    }
                }
                JSONArray os = response.optJSONArray("operator_stats");
                if (os != null) {
                    sb.append("\nOPERATORS:\n");
                    for (int i = 0; i < os.length(); i++) {
                        JSONObject o = os.optJSONObject(i);
                        int t = o.optInt("today_entries", 0);
                        today += t;
                        sb.append("• ").append(o.optString("name"))
                          .append(" → Today: ").append(t)
                          .append(", Total: ").append(o.optInt("total_entries", 0)).append("\n");
                    }
                }
                tvTotalReg.setText(String.valueOf(reg));
                tvTotalVer.setText(String.valueOf(ver));
                tvAdminToday.setText(String.valueOf(today));
                tvAdminSummary.setText(sb.toString().trim());
            }

            @Override
            public void onError(String error) { }
        });
    }
}

package com.idcard.app;

import android.content.Intent;
import android.os.Bundle;
import android.text.Editable;
import android.text.TextWatcher;
import android.view.View;
import android.widget.AdapterView;
import android.widget.ArrayAdapter;
import android.widget.EditText;
import android.widget.ListView;
import android.widget.Spinner;
import android.widget.Toast;

import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;

import org.json.JSONArray;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

public class StudentListActivity extends AppCompatActivity {
    private ListView lvStudents;
    private EditText etSearch;
    private Spinner spinnerStatus, spinnerSort;
    private int schoolId = 0;
    private final List<JSONObject> studentList = new ArrayList<>();
    private StudentAdapter adapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_student_list);

        schoolId = getIntent().getIntExtra("school_id", 0);
        lvStudents = findViewById(R.id.lvStudents);
        etSearch = findViewById(R.id.etSearch);
        spinnerStatus = findViewById(R.id.spinnerFilterStatus);
        spinnerSort = findViewById(R.id.spinnerSort);

        adapter = new StudentAdapter(this, studentList);
        lvStudents.setAdapter(adapter);

        String[] statusOpts = {"All Status", "Verified", "Pending"};
        ArrayAdapter<String> stAdp = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, statusOpts);
        stAdp.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerStatus.setAdapter(stAdp);

        String[] sortOpts = {"Newest First", "Name (A-Z)", "Roll Number", "Verified First", "Pending First"};
        ArrayAdapter<String> sortAdp = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, sortOpts);
        sortAdp.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerSort.setAdapter(sortAdp);

        AdapterView.OnItemSelectedListener listener = new AdapterView.OnItemSelectedListener() {
            @Override public void onItemSelected(AdapterView<?> p, View v, int pos, long id) {
                loadStudents(etSearch.getText().toString().trim());
            }
            @Override public void onNothingSelected(AdapterView<?> p) {}
        };
        spinnerStatus.setOnItemSelectedListener(listener);
        spinnerSort.setOnItemSelectedListener(listener);

        lvStudents.setOnItemClickListener((parent, view, position, id) -> {
            JSONObject st = studentList.get(position);
            SessionManager session = new SessionManager(this);
            if ("admin".equals(session.getUserRole())) {
                boolean isVerified = st.optInt("is_verified", 0) == 1;
                String[] options = {"View / Edit Student", isVerified ? "Unverify Student" : "Verify Student"};
                new AlertDialog.Builder(this)
                        .setTitle(st.optString("name"))
                        .setItems(options, (d, which) -> {
                            if (which == 0) openEdit(st);
                            else toggleVerify(st.optInt("id"), isVerified ? 0 : 1, session.getUserId());
                        }).show();
            } else {
                openEdit(st);
            }
        });

        etSearch.addTextChangedListener(new TextWatcher() {
            @Override public void beforeTextChanged(CharSequence s, int start, int count, int after) {}
            @Override public void onTextChanged(CharSequence s, int start, int before, int count) {
                loadStudents(s.toString().trim());
            }
            @Override public void afterTextChanged(Editable s) {}
        });
    }

    @Override
    protected void onResume() {
        super.onResume();
        loadStudents(etSearch.getText().toString().trim());
    }

    private void loadStudents(String search) {
        int statusPos = spinnerStatus.getSelectedItemPosition();
        String status = statusPos == 1 ? "verified" : (statusPos == 2 ? "pending" : "");
        String url = "students.php?school_id=" + schoolId + "&status=" + status + "&search=" + search;

        ApiClient.get(url, new ApiClient.ApiCallback() {
            @Override
            public void onSuccess(JSONObject response) {
                studentList.clear();
                JSONArray arr = response.optJSONArray("students");
                if (arr != null) {
                    for (int i = 0; i < arr.length(); i++) {
                        studentList.add(arr.optJSONObject(i));
                    }
                }
                applySort();
                adapter.notifyDataSetChanged();
            }

            @Override
            public void onError(String error) {
                Toast.makeText(StudentListActivity.this, "Error loading students", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void applySort() {
        int sortPos = spinnerSort.getSelectedItemPosition();
        if (sortPos == 1) {
            Collections.sort(studentList, (a, b) -> a.optString("name").compareToIgnoreCase(b.optString("name")));
        } else if (sortPos == 2) {
            Collections.sort(studentList, (a, b) -> a.optString("roll_number").compareToIgnoreCase(b.optString("roll_number")));
        } else if (sortPos == 3) {
            Collections.sort(studentList, (a, b) -> Integer.compare(b.optInt("is_verified", 0), a.optInt("is_verified", 0)));
        } else if (sortPos == 4) {
            Collections.sort(studentList, (a, b) -> Integer.compare(a.optInt("is_verified", 0), b.optInt("is_verified", 0)));
        }
    }

    private void openEdit(JSONObject st) {
        Intent intent = new Intent(this, AddStudentActivity.class);
        intent.putExtra("school_id", st.optInt("school_id"));
        intent.putExtra("student_id", st.optInt("id"));
        intent.putExtra("name", st.optString("name"));
        intent.putExtra("dob", st.optString("dob"));
        intent.putExtra("father_name", st.optString("father_name"));
        intent.putExtra("mother_name", st.optString("mother_name"));
        intent.putExtra("class_section", st.optString("class_section"));
        intent.putExtra("roll_number", st.optString("roll_number"));
        intent.putExtra("mobile", st.optString("mobile"));
        intent.putExtra("blood_group", st.optString("blood_group"));
        intent.putExtra("address", st.optString("address"));
        intent.putExtra("photo_path", st.optString("photo_path"));
        startActivity(intent);
    }

    private void toggleVerify(int studentId, int status, int adminId) {
        try {
            JSONObject body = new JSONObject();
            body.put("action", "verify");
            body.put("id", studentId);
            body.put("is_verified", status);
            body.put("verified_by", adminId);
            ApiClient.post("students.php", body, new ApiClient.ApiCallback() {
                @Override
                public void onSuccess(JSONObject response) {
                    Toast.makeText(StudentListActivity.this, response.optString("message", "Updated"), Toast.LENGTH_SHORT).show();
                    loadStudents(etSearch.getText().toString().trim());
                }
                @Override
                public void onError(String error) {
                    Toast.makeText(StudentListActivity.this, "Error: " + error, Toast.LENGTH_SHORT).show();
                }
            });
        } catch (Exception ignored) {}
    }
}

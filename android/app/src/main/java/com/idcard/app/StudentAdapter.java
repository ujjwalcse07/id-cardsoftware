package com.idcard.app;

import android.content.Context;
import android.graphics.Color;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.BaseAdapter;
import android.widget.TextView;

import org.json.JSONObject;

import java.util.List;

public class StudentAdapter extends BaseAdapter {
    private final Context context;
    private final List<JSONObject> students;

    public StudentAdapter(Context context, List<JSONObject> students) {
        this.context = context;
        this.students = students;
    }

    @Override
    public int getCount() { return students.size(); }

    @Override
    public Object getItem(int position) { return students.get(position); }

    @Override
    public long getItemId(int position) { return students.get(position).optInt("id", position); }

    @Override
    public View getView(int position, View convertView, ViewGroup parent) {
        if (convertView == null) {
            convertView = LayoutInflater.from(context).inflate(R.layout.item_student, parent, false);
        }
        JSONObject st = students.get(position);

        TextView tvName = convertView.findViewById(R.id.tvStuName);
        TextView tvMeta = convertView.findViewById(R.id.tvStuMeta);
        TextView tvUid = convertView.findViewById(R.id.tvStuUid);
        TextView tvStatus = convertView.findViewById(R.id.tvStuStatus);

        tvName.setText(st.optString("name"));
        tvMeta.setText("Class: " + st.optString("class_section", "-")
                + " | Roll: " + st.optString("roll_number", "-")
                + " | Mob: " + st.optString("mobile", "-"));
        String uid = st.optString("unique_id", "");
        tvUid.setText(uid.isEmpty() ? "ID #" + st.optInt("id") : "Unique ID: " + uid);

        boolean verified = st.optInt("is_verified", 0) == 1;
        tvStatus.setText(verified ? "Verified" : "Pending");
        tvStatus.setTextColor(Color.parseColor(verified ? "#1E3A8A" : "#DC2626"));

        return convertView;
    }
}

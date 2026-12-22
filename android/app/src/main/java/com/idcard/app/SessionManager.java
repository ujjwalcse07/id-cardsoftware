package com.idcard.app;

import android.content.Context;
import android.content.SharedPreferences;

public class SessionManager {
    private static final String PREF_NAME = "id_card_session";
    private final SharedPreferences prefs;

    public SessionManager(Context context) {
        prefs = context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
    }

    public void saveUser(int id, String name, String role) {
        prefs.edit()
                .putInt("user_id", id)
                .putString("user_name", name)
                .putString("user_role", role)
                .apply();
    }

    public int getUserId() { return prefs.getInt("user_id", 0); }
    public String getUserName() { return prefs.getString("user_name", ""); }
    public String getUserRole() { return prefs.getString("user_role", ""); }

    public void clear() {
        prefs.edit().clear().apply();
    }
}

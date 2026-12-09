/* =====================================================================
   Grand LED — shared configuration (both the CPQ and the admin read this)

   STEP 1: create a free project at https://supabase.com
   STEP 2: run grandled-schema.sql once in Supabase -> SQL Editor
   STEP 3: paste your two keys below (Project Settings -> API)
   STEP 4: create staff logins in Supabase -> Authentication -> Users

   Until you fill this in, both apps run in DEMO mode: nothing is shared,
   nothing is saved, and the demo passwords work. Do NOT go live like that.
   ===================================================================== */
window.GRANDLED_CONFIG = {
  url: "https://mhllntensfnnmjjohixe.supabase.co",       
  anonKey: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1obGxudGVuc2Zubm1qam9oaXhlIiwicm9sZSI6ImFub24iLCJpYXQiOjE3ODQ5NTkyMzQsImV4cCI6MjEwMDUzNTIzNH0.hPCF8n0g1R5My-PWbNNVWD3YyGMmRZkg7e5rRc8jaoE"
};

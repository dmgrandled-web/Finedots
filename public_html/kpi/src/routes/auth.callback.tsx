import { createFileRoute } from "@tanstack/react-router";
import { useEffect, useState } from "react";

export const Route = createFileRoute("/auth/callback")({
  head: () => ({
    meta: [
      { title: "Signing you in — FineDots Employee Portal" },
      { name: "description", content: "Finishing sign-in from the one-time link sent to your registered email address." },
      { property: "og:title", content: "Signing you in — FineDots Employee Portal" },
      { property: "og:description", content: "Finishing sign-in from the one-time email link." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary" },
    ],
  }),
  component: CallbackPage,
});

function CallbackPage() {
  const [msg, setMsg] = useState("Signing you in…");

  useEffect(() => {
    (async () => {
      const hash = new URLSearchParams(window.location.hash.replace(/^#/, ""));
      const accessToken = hash.get("access_token") ?? "";
      if (!accessToken) {
        setMsg("That sign-in link is no longer valid. Go back to the portal and ask for a new code.");
        return;
      }
      try {
        const res = await fetch("/api/portal/auth/exchange", {
          method: "POST",
          headers: { "content-type": "application/json" },
          body: JSON.stringify({ accessToken }),
        });
        const d = await res.json();
        if (!d.ok) throw d;
        try {
          sessionStorage.setItem("portalToken", d.token);
        } catch {
          /* private mode — the portal will simply ask again */
        }
        window.history.replaceState(null, "", "/auth/callback");
        window.location.replace("/");
      } catch (e: any) {
        setMsg(e?.message ?? "We could not finish signing you in. Ask for a new code.");
      }
    })();
  }, []);

  return (
    <main
      style={{
        background: "#F5F5F7",
        color: "#17161A",
        minHeight: "100vh",
        display: "grid",
        placeItems: "center",
        padding: 24,
        fontFamily: "Inter,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif",
      }}
    >
      <div style={{ background: "#fff", border: "1px solid #E8E7EB", borderRadius: 16, padding: 26, maxWidth: 420, textAlign: "center" }}>
        <h1 style={{ fontSize: 18, fontWeight: 800, margin: "0 0 8px" }}>FineDots Employee Portal</h1>
        <p style={{ fontSize: 13.5, color: "#86858F", lineHeight: 1.6, margin: 0 }}>{msg}</p>
        <p style={{ marginTop: 16 }}>
          <a href="/" style={{ color: "#BE0509", fontWeight: 700, fontSize: 13.5 }}>Back to the portal</a>
        </p>
      </div>
    </main>
  );
}
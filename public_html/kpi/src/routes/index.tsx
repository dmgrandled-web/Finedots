import { createFileRoute } from "@tanstack/react-router";
import { useEffect } from "react";
import { PORTAL_MARKUP } from "@/portal/markup";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "FineDots Employee Portal — KPI, Leave & Performance" },
      {
        name: "description",
        content:
          "Secure employee portal for KPI scores, attendance, leave, payslips and performance goals. Sign in with a one-time code sent to your registered email.",
      },
      { property: "og:title", content: "FineDots Employee Portal" },
      {
        property: "og:description",
        content:
          "KPI, attendance, leave and performance in one place. Sign in with a one-time code sent to your registered email.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
    links: [{ rel: "stylesheet", href: "/portal/portal.css" }],
  }),
  component: Portal,
});

function Portal() {
  useEffect(() => {
    if (document.getElementById("portal-app-script")) return;
    const s = document.createElement("script");
    s.id = "portal-app-script";
    s.src = "/portal/portal.js";
    document.body.appendChild(s);
  }, []);

  return <div id="portal-root" dangerouslySetInnerHTML={{ __html: PORTAL_MARKUP }} />;
}

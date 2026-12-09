import { createFileRoute } from "@tanstack/react-router";

const json = (body: unknown, status = 200) =>
  new Response(JSON.stringify(body), {
    status,
    headers: { "content-type": "application/json; charset=utf-8", "cache-control": "no-store" },
  });

async function run({ request, params }: { request: Request; params: Record<string, string> }) {
  const { handle, ApiError } = await import("@/lib/portal-api.server");
  const url = new URL(request.url);
  const path = String(params["_splat"] ?? "").replace(/^\/+|\/+$/g, "");
  let body: Record<string, any> = {};
  if (request.method !== "GET" && request.method !== "HEAD") {
    try {
      const text = await request.text();
      if (text) body = JSON.parse(text);
    } catch {
      return json({ ok: false, error: "bad_json", message: "The request could not be read." }, 400);
    }
  }
  try {
    const out = await handle({
      path,
      method: request.method,
      body: body ?? {},
      query: url.searchParams,
      token: request.headers.get("x-session-token") ?? "",
      csrf: request.headers.get("x-csrf-token") ?? "",
      ip: request.headers.get("cf-connecting-ip") ?? request.headers.get("x-forwarded-for") ?? "",
      ua: (request.headers.get("user-agent") ?? "").slice(0, 300),
      origin: url.origin,
    });
    if (out && typeof out === "object" && "__raw" in out) {
      return new Response(JSON.stringify((out as any).__raw, null, 2), {
        headers: {
          "content-type": "application/json",
          "content-disposition": `attachment; filename="${(out as any).__filename}"`,
        },
      });
    }
    return json({ ok: true, ...(out as object) });
  } catch (err: any) {
    if (err instanceof ApiError) {
      return json({ ok: false, error: err.error, message: err.message, ...err.extra }, err.status);
    }
    console.error("[portal]", err);
    return json({ ok: false, error: "server_error", message: "The server hit an unexpected error." }, 500);
  }
}

export const Route = createFileRoute("/api/portal/$")({
  server: { handlers: { GET: run, POST: run } },
});

/**
 * Base URL of the Laravel API / ad server.
 *
 * Override at build/dev time with `VITE_API_BASE_URL`, e.g. when the backend is
 * reachable somewhere other than the default nginx host. The provided Docker
 * stack serves the app over https on localhost.
 */
export const API_BASE_URL: string =
  import.meta.env.VITE_API_BASE_URL ?? 'https://localhost'

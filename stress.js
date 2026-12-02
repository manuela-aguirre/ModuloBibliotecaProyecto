import http from 'k6/http';
import { check, sleep } from 'k6';

const BASE_URL = (__ENV.BASE_URL || 'http://localhost').replace(/\/$/, '');
const USER_EMAIL = __ENV.K6_USER_EMAIL;
const USER_PASSWORD = __ENV.K6_USER_PASSWORD;
const ADMIN_EMAIL = __ENV.K6_ADMIN_EMAIL;
const ADMIN_PASSWORD = __ENV.K6_ADMIN_PASSWORD;

if (!USER_EMAIL || !USER_PASSWORD || !ADMIN_EMAIL || !ADMIN_PASSWORD) {
  throw new Error(
    'Define K6_USER_EMAIL, K6_USER_PASSWORD, K6_ADMIN_EMAIL y K6_ADMIN_PASSWORD para probar los módulos autenticados.',
  );
}

export const options = {
  stages: [
    { duration: '30s', target: 10 },
    { duration: '1m', target: 20 },
    { duration: '1m', target: 50 },
    { duration: '30s', target: 0 },
  ],
  thresholds: {
    checks: ['rate==1'],
  },
};

export function setup() {
  const response = http.get(`${BASE_URL}/catalogo`, {
    tags: { name: 'Preparar datos de catálogo' },
  });
  check(response, {
    'catálogo disponible para preparar la prueba': (r) => r.status === 200,
  });

  const match = response.body.match(/href="[^"]*\/catalogo\/(\d+)(?:[?#"])/);
  if (!match) {
    throw new Error('El catálogo no contiene libros; carga datos de prueba antes de ejecutar k6.');
  }

  return { bookId: match[1] };
}

function login(email, password, role) {
  const page = http.get(`${BASE_URL}/login`, {
    tags: { name: 'GET /login' },
  });
  const tokenMatch = page.body.match(/<meta name="csrf-token" content="([^"]+)"/);
  const hasLoginForm = page.status === 200 && Boolean(tokenMatch);

  check({ hasLoginForm }, {
    [`formulario de acceso disponible para ${role}`]: (result) => result.hasLoginForm,
  });

  if (!hasLoginForm) {
    return false;
  }

  const response = http.post(
    `${BASE_URL}/login`,
    {
      _token: tokenMatch[1],
      email,
      password,
    },
    {
      redirects: 0,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      tags: { name: `POST /login (${role})` },
    },
  );
  const loggedIn = response.status === 302
    && String(response.headers.Location || '').includes('/dashboard');

  check(response, {
    [`inicio de sesión válido para ${role}`]: () => loggedIn,
  });

  return loggedIn;
}

function getAndCheck(path, role) {
  const response = http.get(`${BASE_URL}${path}`, {
    tags: { name: `GET ${path}` },
  });

  check(response, {
    [`${role}: GET ${path} responde HTTP 200`]: (r) => r.status === 200,
  });
}

let role;
let loginAttempted = false;
let authenticated = false;

export default function (data) {
  if (!role) {
    const roleIndex = __VU % 3;
    role = roleIndex === 0 ? 'publico' : roleIndex === 1 ? 'usuario' : 'administrador';
  }

  if (role !== 'publico' && !loginAttempted) {
    loginAttempted = true;
    authenticated = role === 'usuario'
      ? login(USER_EMAIL, USER_PASSWORD, role)
      : login(ADMIN_EMAIL, ADMIN_PASSWORD, role);
  }

  if (role !== 'publico' && !authenticated) {
    sleep(1);
    return;
  }

  const publicRoutes = [
    '/',
    '/catalogo',
    `/catalogo/${data.bookId}`,
    '/politica-datos',
    '/login',
    '/register',
    '/forgot-password',
  ];
  const userRoutes = [
    ...publicRoutes,
    '/profile',
    '/mis-reservas',
    '/mis-prestamos',
  ];
  const adminRoutes = [
    ...userRoutes,
    '/dashboard',
    '/usuarios',
    '/usuarios/historial',
    '/libros',
    '/libros/create',
    `/libros/${data.bookId}/ejemplares`,
    '/prestamos',
    '/prestamos/nuevo',
    '/reservas',
    '/inventario/kardex',
    '/inventario/ajustes',
    '/adquisiciones',
    '/proveedores',
    '/importaciones/catalogo',
    '/ubicaciones',
    '/reportes',
    '/auditoria',
  ];
  const routes = role === 'administrador'
    ? adminRoutes
    : role === 'usuario'
      ? userRoutes
      : publicRoutes;
  const path = routes[__ITER % routes.length];

  getAndCheck(path, role);
  sleep(1);
}

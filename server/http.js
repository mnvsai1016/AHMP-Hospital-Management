export function fail(status, message) {
  throw Object.assign(new Error(message), { status });
}

export function fields(body, names, limit = 255) {
  return names.map((name) => {
    const value = body?.[name];
    if (typeof value !== 'string' || !value.trim() || value.trim().length > limit) {
      fail(400, `Enter a valid ${name}.`);
    }
    return value.trim();
  });
}

export function email(value) {
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) fail(400, 'Enter a valid email address.');
  return value.toLowerCase();
}

export function id(value) {
  const result = Number(value);
  if (!Number.isSafeInteger(result) || result < 1 || result > 2147483647) fail(400, 'Invalid record ID.');
  return result;
}

export function date(value) {
  if (typeof value !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(value)) fail(400, 'Enter a valid date.');
  const parsed = new Date(value);
  if (Number.isNaN(+parsed) || parsed.toISOString().slice(0, 10) !== value) fail(400, 'Enter a valid date.');
  return value;
}

export function time(value) {
  if (typeof value !== 'string' || !/^([01]\d|2[0-3]):[0-5]\d$/.test(value)) fail(400, 'Enter a valid time.');
  return value;
}

export function phone(value) {
  if (!/^\d{7,15}$/.test(value)) fail(400, 'Enter a contact number with 7 to 15 digits.');
  return value;
}

export function money(value) {
  if (!/^\d{1,7}(\.\d{1,2})?$/.test(value)) fail(400, 'Enter a valid amount.');
  return Number(value);
}

export function hospitalDateTime() {
  const parts = new Intl.DateTimeFormat('sv-SE', {
    timeZone: process.env.HOSPITAL_TIMEZONE || 'Asia/Kolkata',
    dateStyle: 'short', timeStyle: 'short',
  }).format(new Date());
  return parts.replace(' ', 'T');
}

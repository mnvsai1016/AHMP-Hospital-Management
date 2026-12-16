export async function api(path, method = 'GET', data = {}) {
  const options = method === 'GET' ? {} : {
    method, headers: { 'Content-Type': 'application/json', 'X-AHMP-Request': '1' }, body: JSON.stringify(data),
  };
  const response = await fetch(`/api${path}`, options);
  if (!response.ok) {
    const result = await response.json().catch(() => ({}));
    throw Object.assign(new Error(result.error || 'The request could not be completed.'), { status: response.status });
  }
  if (response.headers.get('content-type')?.includes('application/json')) return response.json();
}

export function el(tag, attrs = {}, ...children) {
  const node = document.createElement(tag);
  for (const [key, value] of Object.entries(attrs)) {
    if (value === undefined || value === false) continue;
    node.setAttribute(key, value === true ? '' : value);
  }
  node.append(...children.filter((child) => child !== undefined && child !== null));
  return node;
}

export function notice(target, message, error = false) {
  target.textContent = message;
  target.classList.toggle('error', error);
}

export function action(label, run, secondary = false) {
  const button = el('button', { type: 'button', class: secondary ? 'secondary' : '' }, label);
  button.addEventListener('click', async () => {
    button.disabled = true;
    try { await run(); } finally { button.disabled = false; }
  });
  return button;
}

export function form(spec, label, submit, defaults = {}, status = el('p', { role: 'status' })) {
  const grid = el('div', { class: 'form-grid' });
  for (const [name, caption, type = 'text', options = []] of spec) {
    const tag = type === 'select' || type === 'textarea' ? type : 'input';
    const input = el(tag, { name, type: tag === 'input' ? (type === 'optional' ? 'text' : type) : undefined, required: type !== 'optional',
      maxlength: tag === 'select' ? undefined : type === 'password' ? 128 : tag === 'textarea' ? 5000 : 255 });
    if (type === 'select') {
      input.append(el('option', { value: '' }, 'Select…'));
      for (const [value, text] of options) input.append(el('option', { value }, text));
    }
    input.value = defaults[name] ?? '';
    grid.append(el('label', {}, caption, input));
  }
  const button = el('button', { type: 'submit' }, label);
  const node = el('form', {}, grid, button, status);
  node.addEventListener('submit', async (event) => {
    event.preventDefault();
    button.disabled = true;
    notice(status, '');
    try { await submit(Object.fromEntries(new FormData(node)), node); }
    catch (error) { notice(status, error.message, true); }
    finally { button.disabled = false; }
  });
  return node;
}

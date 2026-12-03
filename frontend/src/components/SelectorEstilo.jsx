import { useState } from 'react';
import { postJson } from '../lib/api.js';
import { ESTILOS, TEMAS } from '../lib/estilos.js';

export default function SelectorEstilo() {
  const [style, setStyle] = useState('rock');
  const [temas, setTemas] = useState([]);
  const [mensaje, setMensaje] = useState('');

  function alternarTema(slug) {
    setTemas((actuales) =>
      actuales.includes(slug) ? actuales.filter((t) => t !== slug) : [...actuales, slug]
    );
  }

  async function enviar(evento) {
    evento.preventDefault();
    try {
      const datos = await postJson('/api/disponibilidad.php', { style, themes: temas });
      setMensaje(`PHP acepta «${datos.style}»`);
    } catch (e) {
      setMensaje(`Error ${e.status}: ${e.message}`);
    }
  }

  return (
    <form className="tarjeta" onSubmit={enviar}>
      <label htmlFor="style">Estilo musical</label>
      <select id="style" value={style} onChange={(e) => setStyle(e.target.value)}>
        {ESTILOS.map((es) => (
          <option key={es.slug} value={es.slug}>
            {es.nombre}
          </option>
        ))}
        <option value="feliz">Estilo no válido (provoca un 422)</option>
      </select>

      <fieldset>
        <legend>Temas</legend>
        {TEMAS.map((t) => (
          <label key={t.slug} className="chip">
            <input
              type="checkbox"
              checked={temas.includes(t.slug)}
              onChange={() => alternarTema(t.slug)}
            />
            {t.nombre}
          </label>
        ))}
      </fieldset>

      <button type="submit">Comprobar con PHP</button>
      {mensaje && <p role="status">{mensaje}</p>}
    </form>
  );
}
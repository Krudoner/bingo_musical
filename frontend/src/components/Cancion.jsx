export default function Cancion({ cancion }) {
  return (
    <div className="casilla">
      <strong>{cancion.title}</strong>
      <small>Artista: {cancion.artist}</small>
      {cancion.style_slug && <small>Estilo: {cancion.style_slug}</small>}
    </div>
  );
}
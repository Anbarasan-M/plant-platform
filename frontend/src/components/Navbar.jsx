import { Link } from "react-router-dom"

function Navbar() {
  return (
    <nav style={{padding: "15px", borderBottom: "1px solid #ccc"}}>
      <h2>🌱 Verdancy</h2>

      <Link to="/">Home</Link> |{" "}
      <Link to="/shop">Shop</Link>
    </nav>
  )
}

export default Navbar
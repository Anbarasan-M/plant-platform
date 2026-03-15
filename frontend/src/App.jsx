import heroImg from "./assets/hero.png"

function App() {
  return (
    <div className="min-h-screen bg-green-50 flex flex-col items-center justify-center">

      <h1 className="text-5xl font-bold text-green-700 mb-6">
        Plant Project 🌱
      </h1>

      <p className="text-gray-700 text-lg mb-8">
        Your one stop plant shop
      </p>

      <img
        src={heroImg}
        alt="Plant Hero"
        className="w-60 rounded-xl shadow-lg"
      />

      <button className="mt-8 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
        Shop Plants
      </button>

    </div>
  )
}

export default App
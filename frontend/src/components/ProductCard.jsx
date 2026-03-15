function ProductCard({ product }) {
  return (
    <div className="bg-white rounded-xl shadow-md p-4 hover:shadow-lg transition">

      <div className="h-40 bg-green-100 rounded-md mb-4"></div>

      <h3 className="text-lg font-semibold text-gray-800">
        {product.name_en}
      </h3>

      <p className="text-green-600 font-bold mt-2">
        ₹ {product.price}
      </p>

      <button className="mt-4 w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
        Add to Cart
      </button>

    </div>
  )
}

export default ProductCard
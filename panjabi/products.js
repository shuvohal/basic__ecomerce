

// products.js
// NOTE: productdetails.html এই window.PRODUCTS ব্যবহার করে ডাটা নেয়

window.PRODUCTS = [
  // =========================
  // SILK
  // =========================
  {
    id: 1,
    category: "silk",
    name: "সিল্ক পাঞ্জাবি",
    description: "উচ্চমানের সিল্ক দিয়ে তৈরি, বিশেষ অনুষ্ঠানের জন্য উপযোগী। আরামদায়ক, ঝকঝকে ফিনিশ এবং প্রিমিয়াম লুক।",
    price: 2500,
    images: [
      "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975693411-bdd0a94c1cf5?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975945021-7e7b1db9d3b5?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975680760-1d1db51700d4?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["S", "M", "L", "XL", "XXL"],
    colors: [
      { name: "White", code: "#ffffff" },
      { name: "Black", code: "#111827" },
      { name: "Navy", code: "#0b1f44" },
      { name: "Maroon", code: "#7f1d1d" }
    ]
  },
  {
    id: 9,
    category: "silk",
    name: "সিল্ক প্রিমিয়াম পাঞ্জাবি",
    description: "সফট সিল্ক ফ্যাব্রিক, উৎসব ও বিয়ের অনুষ্ঠানে মানানসই।",
    price: 2900,
    images: [
      "https://images.unsplash.com/photo-1520975732130-719c2b4f9c5a?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975708799-5f6bca6f7e9d?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975714057-7f11e1d1c1be?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Cream", code: "#fff7ed" },
      { name: "Chocolate", code: "#451a03" },
      { name: "Olive", code: "#365314" }
    ]
  },

  // =========================
  // COTTON
  // =========================
  {
    id: 2,
    category: "cotton",
    name: "কটন পাঞ্জাবি",
    description: "১০০% সুতি কাপড় দিয়ে তৈরি, দৈনন্দিন ব্যবহারের জন্য আরামদায়ক ও টেকসই।",
    price: 1800,
    images: [
      "https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975746806-2d2d8d1911a6?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975725004-2a55d21b87f2?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["S", "M", "L", "XL", "XXL"],
    colors: [
      { name: "Sky", code: "#38bdf8" },
      { name: "White", code: "#ffffff" },
      { name: "Black", code: "#111827" },
      { name: "Gray", code: "#94a3b8" }
    ]
  },
  {
    id: 10,
    category: "cotton",
    name: "হালকা কটন পাঞ্জাবি",
    description: "গরমের জন্য হালকা ও বাতাস চলাচল করে এমন কটন। অফিস/ডেইলি ওয়্যার।",
    price: 1600,
    images: [
      "https://images.unsplash.com/photo-1520975736612-3b1a0d8d0f5f?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975751766-0db1b2e5d57b?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975729293-06d4c24a0f80?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["S", "M", "L", "XL"],
    colors: [
      { name: "Mint", code: "#34d399" },
      { name: "Beige", code: "#f5f5dc" },
      { name: "Navy", code: "#0b1f44" }
    ]
  },

  // =========================
  // EMBROIDERY
  // =========================
  {
    id: 3,
    category: "embroidery",
    name: "এমব্রয়ডারি পাঞ্জাবি",
    description: "হাতে তৈরি এমব্রয়ডারি সহ, পার্টি ও উৎসবের জন্য স্পেশাল।",
    price: 3200,
    images: [
      "https://images.unsplash.com/photo-1621072156002-e2fccdc0b176?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975765871-2a37c2a7a6d6?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975758541-bf4e1d8cc7b2?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Off White", code: "#fff7ed" },
      { name: "Maroon", code: "#7f1d1d" },
      { name: "Black", code: "#111827" }
    ]
  },
  {
    id: 11,
    category: "embroidery",
    name: "হেভি এমব্রয়ডারি পাঞ্জাবি",
    description: "ফেস্টিভাল ও বিয়েতে মানানসই হেভি কাজ। প্রিমিয়াম লুক।",
    price: 3600,
    images: [
      "https://images.unsplash.com/photo-1520975741903-2a4a2b2c0c19?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975730211-8f8d3abfbf46?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975734786-0348e9b4e2a6?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["L", "XL", "XXL"],
    colors: [
      { name: "Gold", code: "#fbbf24" },
      { name: "Navy", code: "#0b1f44" },
      { name: "Chocolate", code: "#451a03" }
    ]
  },

  // =========================
  // LIGHT COTTON / SUMMER
  // =========================
  {
    id: 4,
    category: "cotton",
    name: "হালকা সুতি পাঞ্জাবি",
    description: "গ্রীষ্মকালের জন্য উপযোগী হালকা এবং আরামদায়ক পাঞ্জাবি।",
    price: 1500,
    images: [
      "https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975738980-8d1b2e405d52?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975753018-556f74c3bca6?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["S", "M", "L", "XL"],
    colors: [
      { name: "White", code: "#ffffff" },
      { name: "Sky", code: "#38bdf8" },
      { name: "Sage", code: "#84cc16" }
    ]
  },

  // =========================
  // WOOL
  // =========================
  {
    id: 5,
    category: "wool",
    name: "উল পাঞ্জাবি",
    description: "শীতকালের জন্য উলের তৈরি গরম পাঞ্জাবি, বিভিন্ন রঙে পাওয়া যায়।",
    price: 2800,
    images: [
      "https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975758604-0ee4a7d9e6a7?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975727921-27099a9d0b61?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Charcoal", code: "#334155" },
      { name: "Black", code: "#111827" },
      { name: "Brown", code: "#7c2d12" }
    ]
  },

  // =========================
  // DESIGNER
  // =========================
  {
    id: 6,
    category: "designer",
    name: "ডিজাইনার পাঞ্জাবি",
    description: "নতুন ডিজাইনের সাথে, যুবসমাজের জন্য আকর্ষণীয় পাঞ্জাবি।",
    price: 2200,
    images: [
      "https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975748435-1f4a8c5c98c0?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975744214-54a64d7eae14?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["S", "M", "L", "XL"],
    colors: [
      { name: "Orange", code: "#f97316" },
      { name: "Black", code: "#111827" },
      { name: "White", code: "#ffffff" }
    ]
  },

  // =========================
  // TRADITIONAL
  // =========================
  {
    id: 7,
    category: "traditional",
    name: "ট্রাডিশনাল পাঞ্জাবি",
    description: "প্রথাগত ডিজাইন ও নকশা সহ, বয়স্কদের জন্য উপযোগী।",
    price: 2000,
    images: [
      "https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975757803-8a0cd0f0b43a?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975737018-5af67d0e0f71?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Cream", code: "#fff7ed" },
      { name: "Navy", code: "#0b1f44" },
      { name: "Maroon", code: "#7f1d1d" }
    ]
  },

  // =========================
  // PREMIUM
  // =========================
  {
    id: 8,
    category: "premium",
    name: "প্রিমিয়াম পাঞ্জাবি",
    description: "বিশেষ সুতা দিয়ে তৈরি, দীর্ঘদিন ব্যবহারের জন্য টেকসই ও প্রিমিয়াম ফিনিশ।",
    price: 3500,
    images: [
      "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975740740-8b2bce8e5a4a?auto=format&fit=crop&w=900&q=80",
      "https://images.unsplash.com/photo-1520975756424-99b312c6c872?auto=format&fit=crop&w=900&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Black", code: "#111827" },
      { name: "Gold", code: "#fbbf24" },
      { name: "White", code: "#ffffff" }
    ]
  }
];

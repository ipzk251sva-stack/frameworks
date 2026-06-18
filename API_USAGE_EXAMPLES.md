# 🔧 Приклади використання Country API

## 🐚 cURL (Командний рядок)

### 1. Отримати всі країни

```bash
curl http://localhost:8000/api/countries \
  -H "Accept: application/json"
```

**Варіант з красивим форматуванням (потребує jq):**
```bash
curl http://localhost:8000/api/countries | jq '.'
```

---

### 2. Отримати одну країну за ID

```bash
curl http://localhost:8000/api/countries/1 \
  -H "Accept: application/json"
```

---

### 3. Створити нову країну

```bash
curl -X POST http://localhost:8000/api/countries \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 38000000
  }'
```

**Альтернатива - з файлом:**
```bash
curl -X POST http://localhost:8000/api/countries \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d @country.json
```

Де `country.json` містить:
```json
{
  "name": "Ukraine",
  "code": "UKR",
  "capital": "Kyiv",
  "population": 38000000
}
```

---

### 4. Оновити країну

```bash
curl -X PATCH http://localhost:8000/api/countries/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "population": 40000000
  }'
```

---

### 5. Видалити країну

```bash
curl -X DELETE http://localhost:8000/api/countries/1 \
  -H "Accept: application/json"
```

---

## 💻 JavaScript (Fetch API)

### 1. Отримати всі країни

```javascript
fetch('http://localhost:8000/api/countries')
  .then(response => response.json())
  .then(data => console.log(data))
  .catch(error => console.error('Error:', error));
```

---

### 2. Отримати одну країну

```javascript
const id = 1;

fetch(`http://localhost:8000/api/countries/${id}`)
  .then(response => response.json())
  .then(data => console.log(data))
  .catch(error => console.error('Error:', error));
```

---

### 3. Створити нову країну

```javascript
const newCountry = {
  name: 'Ukraine',
  code: 'UKR',
  capital: 'Kyiv',
  population: 38000000
};

fetch('http://localhost:8000/api/countries', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(newCountry)
})
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Country created:', data.data);
    } else {
      console.error('Error:', data.errors);
    }
  })
  .catch(error => console.error('Error:', error));
```

---

### 4. Оновити країну

```javascript
const id = 1;
const updates = {
  population: 40000000
};

fetch(`http://localhost:8000/api/countries/${id}`, {
  method: 'PATCH',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(updates)
})
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Country updated:', data.data);
    } else {
      console.error('Error:', data.errors);
    }
  })
  .catch(error => console.error('Error:', error));
```

---

### 5. Видалити країну

```javascript
const id = 1;

fetch(`http://localhost:8000/api/countries/${id}`, {
  method: 'DELETE',
  headers: {
    'Accept': 'application/json'
  }
})
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Country deleted');
    } else {
      console.error('Error:', data.message);
    }
  })
  .catch(error => console.error('Error:', error));
```

---

### 6. Комплексний приклад - CRUD з класом

```javascript
class CountryAPI {
  constructor(baseURL = 'http://localhost:8000/api') {
    this.baseURL = baseURL;
  }

  async getAll() {
    const response = await fetch(`${this.baseURL}/countries`);
    return response.json();
  }

  async getById(id) {
    const response = await fetch(`${this.baseURL}/countries/${id}`);
    return response.json();
  }

  async create(country) {
    const response = await fetch(`${this.baseURL}/countries`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(country)
    });
    return response.json();
  }

  async update(id, country) {
    const response = await fetch(`${this.baseURL}/countries/${id}`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(country)
    });
    return response.json();
  }

  async delete(id) {
    const response = await fetch(`${this.baseURL}/countries/${id}`, {
      method: 'DELETE'
    });
    return response.json();
  }
}

// Використання:
const api = new CountryAPI();

// Отримати всі
api.getAll().then(data => console.log(data));

// Створити
api.create({
  name: 'Ukraine',
  code: 'UKR',
  capital: 'Kyiv',
  population: 38000000
}).then(data => console.log(data));

// Оновити
api.update(1, { population: 40000000 }).then(data => console.log(data));

// Видалити
api.delete(1).then(data => console.log(data));
```

---

## 🐍 Python (requests library)

### Установка бібліотеки:
```bash
pip install requests
```

### 1. Отримати всі країни

```python
import requests

response = requests.get('http://localhost:8000/api/countries')
data = response.json()
print(data)
```

---

### 2. Отримати одну країну

```python
import requests

id = 1
response = requests.get(f'http://localhost:8000/api/countries/{id}')
data = response.json()
print(data)
```

---

### 3. Створити нову країну

```python
import requests

new_country = {
    'name': 'Ukraine',
    'code': 'UKR',
    'capital': 'Kyiv',
    'population': 38000000
}

response = requests.post(
    'http://localhost:8000/api/countries',
    json=new_country
)
data = response.json()
print(data)
```

---

### 4. Оновити країну

```python
import requests

id = 1
updates = {
    'population': 40000000
}

response = requests.patch(
    f'http://localhost:8000/api/countries/{id}',
    json=updates
)
data = response.json()
print(data)
```

---

### 5. Видалити країну

```python
import requests

id = 1
response = requests.delete(f'http://localhost:8000/api/countries/{id}')
data = response.json()
print(data)
```

---

### 6. Комплексний клас

```python
import requests
from typing import Dict, Any, List

class CountryAPI:
    def __init__(self, base_url: str = 'http://localhost:8000/api'):
        self.base_url = base_url
        self.session = requests.Session()

    def get_all(self) -> Dict[str, Any]:
        """Get all countries"""
        response = self.session.get(f'{self.base_url}/countries')
        return response.json()

    def get_by_id(self, id: int) -> Dict[str, Any]:
        """Get country by ID"""
        response = self.session.get(f'{self.base_url}/countries/{id}')
        return response.json()

    def create(self, country: Dict[str, Any]) -> Dict[str, Any]:
        """Create new country"""
        response = self.session.post(
            f'{self.base_url}/countries',
            json=country
        )
        return response.json()

    def update(self, id: int, country: Dict[str, Any]) -> Dict[str, Any]:
        """Update country"""
        response = self.session.patch(
            f'{self.base_url}/countries/{id}',
            json=country
        )
        return response.json()

    def delete(self, id: int) -> Dict[str, Any]:
        """Delete country"""
        response = self.session.delete(f'{self.base_url}/countries/{id}')
        return response.json()

# Використання:
api = CountryAPI()

# Get all
all_countries = api.get_all()
print(all_countries)

# Create
new_country = {
    'name': 'Ukraine',
    'code': 'UKR',
    'capital': 'Kyiv',
    'population': 38000000
}
created = api.create(new_country)
print(created)

# Get by ID
country = api.get_by_id(1)
print(country)

# Update
updates = {'population': 40000000}
updated = api.update(1, updates)
print(updated)

# Delete
deleted = api.delete(1)
print(deleted)
```

---

## 📱 React (з использованием axios)

### Установка:
```bash
npm install axios
```

### Компонент:

```jsx
import React, { useState, useEffect } from 'react';
import axios from 'axios';

function CountryApp() {
  const [countries, setCountries] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [form, setForm] = useState({
    name: '',
    code: '',
    capital: '',
    population: ''
  });

  const API_URL = 'http://localhost:8000/api/countries';

  // Get all countries
  useEffect(() => {
    fetchCountries();
  }, []);

  const fetchCountries = async () => {
    try {
      setLoading(true);
      const response = await axios.get(API_URL);
      setCountries(response.data.data);
      setError(null);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  // Create country
  const handleCreate = async (e) => {
    e.preventDefault();
    try {
      const response = await axios.post(API_URL, form);
      if (response.data.success) {
        setCountries([...countries, response.data.data]);
        setForm({ name: '', code: '', capital: '', population: '' });
        alert('Country created!');
      }
    } catch (err) {
      alert('Error: ' + err.message);
    }
  };

  // Delete country
  const handleDelete = async (id) => {
    if (window.confirm('Delete this country?')) {
      try {
        await axios.delete(`${API_URL}/${id}`);
        setCountries(countries.filter(c => c.id !== id));
        alert('Country deleted!');
      } catch (err) {
        alert('Error: ' + err.message);
      }
    }
  };

  return (
    <div style={{ padding: '20px' }}>
      <h1>Country Manager</h1>

      {error && <p style={{ color: 'red' }}>Error: {error}</p>}

      <form onSubmit={handleCreate} style={{ marginBottom: '20px' }}>
        <input
          type="text"
          placeholder="Country name"
          value={form.name}
          onChange={(e) => setForm({ ...form, name: e.target.value })}
          required
        />
        <input
          type="text"
          placeholder="Code (3 chars)"
          value={form.code}
          onChange={(e) => setForm({ ...form, code: e.target.value })}
          maxLength="3"
          required
        />
        <input
          type="text"
          placeholder="Capital"
          value={form.capital}
          onChange={(e) => setForm({ ...form, capital: e.target.value })}
          required
        />
        <input
          type="number"
          placeholder="Population"
          value={form.population}
          onChange={(e) => setForm({ ...form, population: e.target.value })}
        />
        <button type="submit">Create</button>
      </form>

      {loading && <p>Loading...</p>}

      <table border="1" cellPadding="10">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Code</th>
            <th>Capital</th>
            <th>Population</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {countries.map((country) => (
            <tr key={country.id}>
              <td>{country.id}</td>
              <td>{country.name}</td>
              <td>{country.code}</td>
              <td>{country.capital}</td>
              <td>{country.population || '-'}</td>
              <td>
                <button onClick={() => handleDelete(country.id)}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default CountryApp;
```

---

## 🛠️ jQuery (старий спосіб, але іноді використовується)

```javascript
// Get all
$.ajax({
  url: 'http://localhost:8000/api/countries',
  type: 'GET',
  dataType: 'json',
  success: function(data) {
    console.log(data);
  },
  error: function(error) {
    console.error('Error:', error);
  }
});

// Create
$.ajax({
  url: 'http://localhost:8000/api/countries',
  type: 'POST',
  contentType: 'application/json',
  data: JSON.stringify({
    name: 'Ukraine',
    code: 'UKR',
    capital: 'Kyiv',
    population: 38000000
  }),
  success: function(data) {
    console.log('Created:', data);
  },
  error: function(error) {
    console.error('Error:', error);
  }
});

// Delete
$.ajax({
  url: 'http://localhost:8000/api/countries/1',
  type: 'DELETE',
  dataType: 'json',
  success: function(data) {
    console.log('Deleted:', data);
  },
  error: function(error) {
    console.error('Error:', error);
  }
});
```

---

## ✅ Батарея готових тестів

### Bash скрипт для тестування всього

```bash
#!/bin/bash

API="http://localhost:8000/api/countries"

echo "1️⃣  Testing GET /api/countries"
curl -X GET "$API" -H "Accept: application/json"
echo -e "\n"

echo "2️⃣  Testing POST /api/countries"
RESPONSE=$(curl -X POST "$API" \
  -H "Content-Type: application/json" \
  -d '{"name":"Ukraine","code":"UKR","capital":"Kyiv","population":38000000}')
echo "$RESPONSE"
ID=$(echo "$RESPONSE" | grep -o '"id":[0-9]*' | head -1 | grep -o '[0-9]*')
echo -e "\n"

echo "3️⃣  Testing GET /api/countries/$ID"
curl -X GET "$API/$ID" -H "Accept: application/json"
echo -e "\n"

echo "4️⃣  Testing PATCH /api/countries/$ID"
curl -X PATCH "$API/$ID" \
  -H "Content-Type: application/json" \
  -d '{"population":40000000}'
echo -e "\n"

echo "5️⃣  Testing DELETE /api/countries/$ID"
curl -X DELETE "$API/$ID" -H "Accept: application/json"
echo -e "\n"

echo "✅ All tests completed!"
```

---

**Цей документ містить приклади для швидкого старту!**  
Виберіть найзручніший для вас спосіб і почніть тестувати API.

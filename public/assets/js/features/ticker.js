import { dom } from '../core/dom.js';
import { state } from '../core/state.js';
import { httpGet } from '../core/http.js';

function updateTicker(locationText) {
  state.tickerLocation = locationText;
  const locale = 'vi-VN';
  const now = new Date();
  const formatted = now.toLocaleString(locale, {
    weekday: 'long',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  });
  if (dom.bottomTicker) {
    dom.bottomTicker.textContent = `${formatted} • ${locationText || 'Đang xác định vị trí...'}`;
  }
}

async function loadVisitorCounter() {
  if (!dom.visitorCounter) return;
  
  try {
    // Kiểm tra xem đã đếm lượt truy cập trong session này chưa
    const hasVisited = sessionStorage.getItem('visitor_counted');
    
    if (!hasVisited) {
      // Lần đầu trong session này - tăng counter
      const data = await httpGet(`/api/analytics/visit`);
      dom.visitorCounter.textContent = data.data.visits;
      
      // Đánh dấu đã đếm trong session này
      sessionStorage.setItem('visitor_counted', 'true');
    } else {
      // Đã đếm rồi - chỉ lấy số hiện tại
      const data = await httpGet(`/api/analytics/count`);
      dom.visitorCounter.textContent = data.data.visits;
    }
  } catch (error) {
    console.error('Error loading visitor counter:', error);
  }
}

function startTicker() {
  updateTicker('Đang xác định vị trí...');

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      async (pos) => {
        try {
          const { latitude, longitude } = pos.coords;
          const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}&accept-language=vi`;
          const res = await fetch(url);
          const data = await res.json();
          const address = data.address || {};
          const locationText = [
            address.city || address.town || address.village, 
            address.state, 
            address.country
          ].filter(Boolean).join(', ');
          updateTicker(locationText || `${latitude.toFixed(2)}°, ${longitude.toFixed(2)}°`);
        } catch (error) {
          console.error('Error getting location:', error);
          updateTicker('Không thể xác định vị trí');
        }
      },
      () => {
        updateTicker('Vị trí bị từ chối');
      }
    );
  } else {
    updateTicker('Trình duyệt không hỗ trợ định vị');
  }

  setInterval(() => updateTicker(state.tickerLocation || 'Đang xác định vị trí...'), 1000);
}

export { updateTicker, startTicker, loadVisitorCounter };

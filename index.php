<?php
$data = json_decode(file_get_contents('data.json'), true) ?? [];
usort($data, fn($a, $b) => strtotime($a['time']) - strtotime($b['time']));
?>

<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Roboto', sans-serif; padding: 20px; background: #fafafa; }
  .mat-card { background: white; padding: 16px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  
  /* 設定欄寬比例 */
  th:nth-child(1), td:nth-child(1) { width: 16%; } /* 當地時間 */
  th:nth-child(2), td:nth-child(2) { width: 17%; } /* 原始輸入 */
  th:nth-child(3), td:nth-child(3) { width: 15%; } /* UTC 時間 */
  th:nth-child(4), td:nth-child(4) { width: auto; } /* 描述 (彈性伸縮) */
  th:nth-child(5), td:nth-child(5) { width: 20%; } /* 狀態 */
  
  /* 關鍵修正：確保 th 與 td 統一設定對齊與邊框 */
  th { 
    text-align: left; 
    padding: 12px; 
    border-bottom: 2px solid #ddd; /* 標題下方線條加粗，區隔開來 */
    color: #555;
    font-weight: 500;
  }
  td { 
    padding: 12px; 
    border-bottom: 1px solid #eee; 
    text-align: left; 
  }
  
  .expired { background-color: #555 !important; color: white !important; }
</style>
</head>
<body>
  <h2>行程清單</h2>
  <div class="mat-card">
    <table id="event-table">
      <thead>
        <tr>
          <th>時間 (當地)</th>
          <th>原始輸入 (時區/時間)</th>
          <th>UTC 時間</th>
          <th>描述</th>
          <th>狀態</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <script>
    const data = <?= json_encode($data) ?>;
    const tbody = document.querySelector('#event-table tbody');
    const now = new Date();
    const twoDaysLater = new Date();
    twoDaysLater.setDate(now.getDate() + 2);

    data.forEach(item => {
      const eventTime = new Date(item.time.replace(' ', 'T') + 'Z');
      if (eventTime > twoDaysLater) return;

      const isPast = eventTime < now;
      
      // 輔助函式：截掉秒數
      const formatMin = (str) => str.substring(0, 16); 
      
      // 當地時間顯示 (24小時制，並移除秒)
      const localTime = eventTime.toLocaleString('zh-TW', { 
        hour12: false,
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
      }).replace(/\//g, '-');
      
      // 更新狀態邏輯
      const status = isPast ? '過期' : (() => {
        const diff = eventTime - now;
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        return `等待中 (剩下 ${h} 小時 ${m} 分鐘)`;
      })();

      const row = document.createElement('tr');
      if (isPast) row.className = 'expired';
      
      // 顯示內容
      row.innerHTML = `
        <td>${localTime}</td>
        <td>${formatMin(item.time)} (${item.timezone || 'UTC'})</td>
        <td>${formatMin(item.time)}</td>
        <td>${item.description}</td>
        <td>${status}</td>
      `;
      tbody.appendChild(row);
    });               
  </script>
</body>
</html>
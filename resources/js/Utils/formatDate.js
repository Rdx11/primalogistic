export function formatDate(date, format = 'short') {
  if (!date) return '-';
  
  const d = new Date(date);
  
  if (format === 'short') {
    return d.toLocaleDateString('id-ID');
  }
  
  if (format === 'long') {
    return d.toLocaleDateString('id-ID', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
    });
  }
  
  if (format === 'datetime') {
    return d.toLocaleString('id-ID');
  }
  
  return d.toLocaleDateString('id-ID');
}

export function formatTime(date) {
  if (!date) return '-';
  return new Date(date).toLocaleTimeString('id-ID');
}

export function formatRelativeTime(date) {
  if (!date) return '-';
  
  const now = new Date();
  const then = new Date(date);
  const diffInSeconds = Math.floor((now - then) / 1000);
  
  if (diffInSeconds < 60) return `${diffInSeconds} detik yang lalu`;
  if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} menit yang lalu`;
  if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} jam yang lalu`;
  return `${Math.floor(diffInSeconds / 86400)} hari yang lalu`;
}

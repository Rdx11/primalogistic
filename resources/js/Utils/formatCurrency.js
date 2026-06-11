export function formatCurrency(amount) {
  if (amount === null || amount === undefined) return 'Rp 0';
  
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(amount);
}

export function formatNumber(number) {
  if (number === null || number === undefined) return '0';
  return new Intl.NumberFormat('id-ID').format(number);
}

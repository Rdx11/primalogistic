export const ORDER_STATUS = {
  PENDING: 'pending',
  ASSIGNED: 'assigned',
  EN_ROUTE_TO_PICKUP: 'en_route_to_pickup',
  AT_PICKUP: 'at_pickup',
  IN_TRANSIT: 'in_transit',
  AT_DELIVERY: 'at_delivery',
  DELIVERED: 'delivered',
  FAILED: 'failed',
  CANCELLED: 'cancelled',
};

export const ORDER_STATUS_LABELS = {
  [ORDER_STATUS.PENDING]: 'Pending',
  [ORDER_STATUS.ASSIGNED]: 'Assigned',
  [ORDER_STATUS.EN_ROUTE_TO_PICKUP]: 'En Route to Pickup',
  [ORDER_STATUS.AT_PICKUP]: 'At Pickup',
  [ORDER_STATUS.IN_TRANSIT]: 'In Transit',
  [ORDER_STATUS.AT_DELIVERY]: 'At Delivery',
  [ORDER_STATUS.DELIVERED]: 'Delivered',
  [ORDER_STATUS.FAILED]: 'Failed',
  [ORDER_STATUS.CANCELLED]: 'Cancelled',
};

export const ORDER_STATUS_COLORS = {
  [ORDER_STATUS.PENDING]: 'gray',
  [ORDER_STATUS.ASSIGNED]: 'blue',
  [ORDER_STATUS.EN_ROUTE_TO_PICKUP]: 'indigo',
  [ORDER_STATUS.AT_PICKUP]: 'purple',
  [ORDER_STATUS.IN_TRANSIT]: 'yellow',
  [ORDER_STATUS.AT_DELIVERY]: 'orange',
  [ORDER_STATUS.DELIVERED]: 'green',
  [ORDER_STATUS.FAILED]: 'red',
  [ORDER_STATUS.CANCELLED]: 'red',
};

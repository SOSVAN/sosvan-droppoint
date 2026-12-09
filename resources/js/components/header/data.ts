// Unauthorized user header routes
export const routesForUnauthorizedUserHeader = [
  '/sender/unauthorized/new-order',
  '/sender/unauthorized/order-preview',
  '/sender/unauthorized/order-payment',
  '/sender/unauthorized/order-success',
  '/cancel-payment',
  '/process-payment',
];
// Authorized user header routes
export const routesForAuthorizedUserHeader = ['/driver', '/sender', '/drop-point'];

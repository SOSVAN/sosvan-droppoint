export const filterOrdersTable = ({ store, fromDate, toDate, statuses }) => {
    // A function to check if the order's status is among the checked statuses
    const isStatusValid = (orderStatus) => {
        return statuses.some(
            (statusObj) =>
                statusObj.isChecked && statusObj.status === orderStatus
        );
    };

    // Start with all orders
    let filteredOrders = store.state.sender.orders;

    // Filter by date if necessary
    if (fromDate || toDate) {
        let adjustedFromDate = fromDate ? new Date(fromDate) : null;
        let adjustedToDate = toDate ? new Date(toDate) : new Date();

        // This is important to filter toDate days
        if (toDate) {
            adjustedToDate.setHours(23, 59, 59, 999);
        }

        filteredOrders = filteredOrders.filter((order) => {
            const orderDate = new Date(order.created_at);

            // Scenario: fromDate is null, toDate is not
            if (!adjustedFromDate && adjustedToDate) {
                return orderDate <= adjustedToDate;
            }
            // Scenario: fromDate is not null, toDate is null
            else if (adjustedFromDate && !toDate) {
                return orderDate >= adjustedFromDate;
            }
            // Scenario: both fromDate and toDate are not null
            else if (adjustedFromDate && adjustedToDate) {
                return (
                    orderDate >= adjustedFromDate &&
                    orderDate <= adjustedToDate
                );
            }
            return true; // If none of the conditions apply, keep the order
        });
    }

    // Filter by statuses if necessary
    if (statuses && statuses.some((s) => s.isChecked)) {
        filteredOrders = filteredOrders.filter((order) =>
            isStatusValid(order.status)
        );
    }

    return filteredOrders;
};
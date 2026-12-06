export default function printMealInvoice() {
    document.body.classList.add('printing-day-meal-invoice');
    window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => window.print());
    });
}

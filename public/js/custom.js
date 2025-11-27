function commaNumbers(num) {
    return num.replace(/\D/g, '') // Remove non-digit characters
              .replace(/\B(?=(\d{3})+(?!\d))/g, ','); // Add commas
}
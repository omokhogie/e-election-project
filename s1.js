// Set the countdown duration (in seconds)
let countdownDuration = 86400; // 5 minutes (300 seconds)

// Function to start the countdown
function startCountdown() {
    const timerElement = document.querySelector(".countdown");

    // Check if there's a saved end time in localStorage
    const savedEndTime = localStorage.getItem("countdownEndTime");
    let endTime;

    if (savedEndTime) {
        // Use the saved end time
        endTime = new Date(savedEndTime);
    } else {
        // Calculate the end time and save it in localStorage
        endTime = new Date();
        endTime.setSeconds(endTime.getSeconds() + countdownDuration);
        localStorage.setItem("countdownEndTime", endTime);
    }

    const interval = setInterval(() => {
        // Calculate the remaining time
        const now = new Date();
        const remainingTime = Math.floor((endTime - now) / 1000);

        if (remainingTime >= 0) {
            // Calculate minutes and seconds
            const minutes = Math.floor(remainingTime / 60);
            const seconds = remainingTime % 60;

            // Update the timer display
            timerElement.textContent = `Time Remaining: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        } else {
            // Stop the countdown when it reaches 0
            clearInterval(interval);
            timerElement.textContent = "Time's up!";
            localStorage.removeItem("countdownEndTime"); // Clear the saved end time
            alert("Time is up! Voting is now closed.");
        }
    }, 1000); // Update every second
}

// Start the countdown when the page loads
window.onload = startCountdown;
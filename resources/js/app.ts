import "./bootstrap";

const form = document.getElementById("addJobForm") as HTMLFormElement;
const saveBtn = document.getElementById("saveBtn") as HTMLButtonElement;

if (form) {
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        // Loading State
        saveBtn.disabled = true;
        saveBtn.innerText = "Saving...";

        const title = (document.getElementById("title") as HTMLInputElement)
            .value;
        const company = (document.getElementById("company") as HTMLInputElement)
            .value;
        const description = (
            document.getElementById("description") as HTMLTextAreaElement
        ).value;

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        try {
            const response = await fetch("/applications", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken || "",
                },
                body: JSON.stringify({
                    title: title,
                    company_name: company,
                    job_description: description,
                }),
            });

            if (response.ok) {
                window.location.reload();
            } else {
                alert("Error saving job. Check console.");
                console.error(await response.json());
            }
        } catch (error) {
            console.error("Network error:", error);
            alert("System Error.");
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerText = "💾 Save Job";
        }
    });
}

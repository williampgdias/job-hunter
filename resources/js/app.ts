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

const generateBtns = document.querySelectorAll(".generate-btn");

generateBtns.forEach((btn) => {
    btn.addEventListener("click", async () => {
        const button = btn as HTMLButtonElement;
        const jobId = button.dataset.id;

        if (!jobId) return;

        const originalText = button.innerText;
        button.disabled = true;
        button.innerText = "🤖 Writing...";
        button.classList.remove("bg-yellow-100", "text-yellow-700");
        button.classList.add("bg-blue-100", "text-blue-700");

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        try {
            const response = await fetch(`/applications/${jobId}/generate`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken || "",
                },
            });

            if (response.ok) {
                window.location.reload();
            } else {
                alert("AI failed to write the letter.");
                button.innerText = originalText;
                button.disabled = false;
            }
        } catch (error) {
            console.error(error);
            alert("System error.");
            button.innerText = originalText;
            button.disabled = false;
        }
    });
});

// MODAL LOGIC
const modal = document.getElementById("letterModal");
const modalContent = document.getElementById("modalContent");
const closeModalBtn = document.getElementById("closeModalBtn");
const closeModalFooterBtn = document.getElementById("closeModalFooterBtn");
const copyBtn = document.getElementById("copyBtn");

const closeModal = () => {
    modal?.classList.add("hidden");
};

// OPEN MODAL
document.querySelectorAll(".view-letter-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
        const button = btn as HTMLButtonElement;
        const id = button.dataset.id;

        const contentDiv = document.getElementById(`letter-content-${id}`);

        if (contentDiv && modal && modalContent) {
            modalContent.innerText = contentDiv.innerText.trim();
            modal.classList.remove("hidden");
        }
    });
});

closeModalBtn?.addEventListener("click", closeModal);
closeModalFooterBtn?.addEventListener("click", closeModal);

modal?.addEventListener("click", (e) => {
    if (e.target === modal) closeModal();
});

copyBtn?.addEventListener("click", () => {
    if (modalContent) {
        navigator.clipboard.writeText(modalContent.innerText);
        const originalText = copyBtn.innerText;
        copyBtn.innerText = "✅ Copied!";
        setTimeout(() => (copyBtn.innerText = originalText), 2000);
    }
});

(() => {
  const modal = document.querySelector("[data-delete-modal]");

  if (!modal) {
    return;
  }

  const triggers = document.querySelectorAll("[data-delete-trigger]");
  const form = modal.querySelector("[data-delete-form]");
  const name = modal.querySelector("[data-delete-name]");
  const identifier = modal.querySelector("[data-delete-id]");
  const confirmButton = modal.querySelector("[data-delete-confirm]");
  const closeButtons = modal.querySelectorAll("[data-close-delete-modal]");
  let previouslyFocused = null;

  const closeModal = (restoreFocus = true) => {
    modal.hidden = true;
    document.body.style.overflow = "";

    if (restoreFocus && previouslyFocused) {
      previouslyFocused.focus();
    }

    previouslyFocused = null;
  };

  const openModal = (trigger) => {
    previouslyFocused = trigger;
    name.textContent = trigger.dataset.deleteName || "este registro";
    identifier.value = trigger.dataset.deleteId || "";

    if (trigger.dataset.deleteAction) {
      form.action = trigger.dataset.deleteAction;
    }

    modal.hidden = false;
    document.body.style.overflow = "hidden";
    confirmButton.focus();
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      openModal(trigger);
    });
  });

  closeButtons.forEach((button) => {
    button.addEventListener("click", () => closeModal());
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.hidden) {
      closeModal();
    }
  });
})();

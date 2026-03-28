document.addEventListener("DOMContentLoaded", () => {
    const projectsPrimary = document.getElementById("projects-primary");
    const moreProjects = document.getElementById("more-projects");
    const projectDots = document.querySelectorAll(".projects-dot");

    const contactForm = document.getElementById("contact-form");
    const contactStatus = document.getElementById("contact-status");

    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const messageInput = document.getElementById("message");

    const nameError = document.getElementById("name-error");
    const emailError = document.getElementById("email-error");
    const messageError = document.getElementById("message-error");

    const setFieldState = (input, errorMessage, errorElement) => {
        if (input) {
            input.setCustomValidity(errorMessage);
            input.classList.toggle("is-invalid", !!errorMessage);
            input.classList.toggle("is-valid", !errorMessage && input.value.trim() !== "");
            input.setAttribute("aria-invalid", errorMessage ? "true" : "false");
        }

        if (errorElement) {
            errorElement.textContent = errorMessage;
        }
    };

    const clearFieldState = (input, errorElement) => {
        if (input) {
            input.classList.remove("is-invalid", "is-valid");
            input.setCustomValidity("");
            input.setAttribute("aria-invalid", "false");
        }

        if (errorElement) {
            errorElement.textContent = "";
        }
    };

    const nameRegex = /^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/;
    const emailRegex = /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/;
    const disallowedMessageCharsRegex = /[^A-Za-z0-9\s.,!?()'"@#:\-\/\r\n]/g;
    const allowedMessageRegex = /^[A-Za-z0-9\s.,!?()'"@#:\-\/\r\n]+$/;

    const validateName = (isRequired = false) => {
        if (!nameInput) return true;

        nameInput.value = nameInput.value.replace(/[^A-Za-z\s'-]/g, "");
        const value = nameInput.value.trim();

        let error = "";

        if (isRequired) {
            if (value === "") {
                error = "Name is required.";
            } else if (value.length < 2) {
                error = "Name must be at least 2 characters.";
            } else if (value.length > 25) {
                error = "Name must be at most 25 characters.";
            } else if (!nameRegex.test(value)) {
                error = "Name must contain English letters only.";
            }
        } else if (value !== "") {
            if (value.length < 2) {
                error = "Name must be at least 2 characters.";
            } else if (value.length > 25) {
                error = "Name must be at most 25 characters.";
            } else if (!nameRegex.test(value)) {
                error = "Name must contain English letters only.";
            }
        }

        if (error) {
            setFieldState(nameInput, error, nameError);
        } else {
            clearFieldState(nameInput, nameError);
        }

        return error === "";
    };

    const validateEmail = (isRequired = false) => {
        if (!emailInput) return true;

        emailInput.value = emailInput.value.replace(/[^A-Za-z0-9._%+\-@]/g, "");
        const value = emailInput.value.trim();

        let error = "";

        if (isRequired) {
            if (value === "") {
                error = "Email is required.";
            } else if (value.length > 40) {
                error = "Email must be at most 40 characters.";
            } else if (/[^\x20-\x7E]/.test(value) || /[\r\n]/.test(value) || !emailRegex.test(value)) {
                error = "Enter a valid email address.";
            } else {
                error = "";
            }
        } else if (value !== "") {
            if (value.length > 40) {
                error = "Email must be at most 40 characters.";
            } else if (
                /[^\x20-\x7E]/.test(value) ||
                /[\r\n]/.test(value) ||
                !emailRegex.test(value)
            ) {
                error = "Enter a valid email address.";
            }
        }

        if (error) {
            setFieldState(emailInput, error, emailError);
        } else {
            clearFieldState(emailInput, emailError);
        }

        return error === "";
    };

    const validateMessage = (isRequired = false) => {
        if (!messageInput) return true;

        messageInput.value = messageInput.value.replace(disallowedMessageCharsRegex, "");
        const value = messageInput.value.trim();

        let error = "";

        if (isRequired) {
            if (value === "") {
                error = "Message is required.";
            } else if (value.length < 10) {
                error = "Message must be at least 10 characters.";
            } else if (value.length > 1500) {
                error = "Message must be at most 1500 characters.";
            } else if (!allowedMessageRegex.test(messageInput.value)) {
                error = "Message must contain English characters only.";
            }
        } else if (value !== "") {
            if (value.length < 10) {
                error = "Message must be at least 10 characters.";
            } else if (value.length > 1500) {
                error = "Message must be at most 1500 characters.";
            } else if (!allowedMessageRegex.test(messageInput.value)) {
                error = "Message must contain English characters only.";
            }
        }

        if (error) {
            setFieldState(messageInput, error, messageError);
        } else {
            clearFieldState(messageInput, messageError);
        }

        return error === "";
    };

    let nameTouched = false;
    let emailTouched = false;
    let messageTouched = false;

    let statusTimeout = null;
    let emptyFieldsTimeout = null;

    if ("scrollRestoration" in history) {
        history.scrollRestoration = "manual";
    }

    window.addEventListener("load", () => {
        window.scrollTo({ top: 0, left: 0, behavior: "auto" });
    });

    window.addEventListener("pageshow", (event) => {
        if (event.persisted) {
            window.scrollTo({ top: 0, left: 0, behavior: "auto" });
        }
    });

    if (nameInput) {
        nameInput.addEventListener("input", () => {
            nameTouched = true;
            nameInput.value = nameInput.value.replace(/[^A-Za-z\s'-]/g, "");
            if (nameError) nameError.textContent = "";
            nameInput.classList.remove("is-invalid");
            nameInput.setCustomValidity("");
            nameInput.setAttribute("aria-invalid", "false");
        });

        nameInput.addEventListener("blur", () => {
            const value = nameInput.value.trim();
            if (value === "") {
                clearFieldState(nameInput, nameError);
            } else {
                validateName(false);
            }
        });

        nameInput.addEventListener("focus", () => {
            if (nameInput.value.trim() === "") {
                clearFieldState(nameInput, nameError);
            }
        });
    }

    if (emailInput) {
        emailInput.addEventListener("input", () => {
            emailTouched = true;
            emailInput.value = emailInput.value.replace(/[^A-Za-z0-9._%+\-@]/g, "");
            if (emailError) emailError.textContent = "";
            emailInput.classList.remove("is-invalid");
            emailInput.setCustomValidity("");
            emailInput.setAttribute("aria-invalid", "false");
        });

        emailInput.addEventListener("blur", () => {
            const value = emailInput.value.trim();
            if (value === "") {
                clearFieldState(emailInput, emailError);
            } else {
                validateEmail(false);
            }
        });

        emailInput.addEventListener("focus", () => {
            if (emailInput.value.trim() === "") {
                clearFieldState(emailInput, emailError);
            }
        });
    }

    if (messageInput) {
        messageInput.addEventListener("input", () => {
            messageTouched = true;
            messageInput.value = messageInput.value.replace(disallowedMessageCharsRegex, "");
            if (messageError) messageError.textContent = "";
            messageInput.classList.remove("is-invalid");
            messageInput.setCustomValidity("");
            messageInput.setAttribute("aria-invalid", "false");
        });

        messageInput.addEventListener("blur", () => {
            const value = messageInput.value.trim();
            if (value === "") {
                clearFieldState(messageInput, messageError);
            } else {
                validateMessage(false);
            }
        });

        messageInput.addEventListener("focus", () => {
            if (messageInput.value.trim() === "") {
                clearFieldState(messageInput, messageError);
            }
        });
    }

    let isAnimating = false;
    let currentSlideIndex = 0;
    let autoRotateInterval = null;

    if (projectsPrimary && moreProjects) {
        const updateDots = (activeIndex) => {
            projectDots.forEach((dot, index) => {
                dot.classList.toggle("is-active", index === activeIndex);
            });
        };

        const switchSlides = (currentSlide, nextSlide, direction) => {
            if (isAnimating) return;

            isAnimating = true;

            currentSlide.classList.remove("is-active", "is-leaving-left", "is-leaving-right");
            nextSlide.classList.remove("is-active", "is-leaving-left", "is-leaving-right");

            currentSlide.classList.add(
                direction === "next" ? "is-leaving-left" : "is-leaving-right"
            );
            nextSlide.classList.add("is-active");

            currentSlide.setAttribute("aria-hidden", "true");
            nextSlide.setAttribute("aria-hidden", "false");

            setTimeout(() => {
                currentSlide.classList.remove("is-leaving-left", "is-leaving-right");
                isAnimating = false;
            }, 1000);
        };

        const goToSlide = (nextIndex) => {
            if (isAnimating || nextIndex === currentSlideIndex) return;

            const currentSlide = currentSlideIndex === 0 ? projectsPrimary : moreProjects;
            const nextSlide = nextIndex === 0 ? projectsPrimary : moreProjects;
            const direction = nextIndex > currentSlideIndex ? "next" : "prev";

            switchSlides(currentSlide, nextSlide, direction);
            currentSlideIndex = nextIndex;
            updateDots(currentSlideIndex);
            restartAutoRotate();
        };

        const rotateSlides = () => {
            if (currentSlideIndex === 0) {
                switchSlides(projectsPrimary, moreProjects, "next");
                currentSlideIndex = 1;
            } else {
                switchSlides(moreProjects, projectsPrimary, "next");
                currentSlideIndex = 0;
            }

            updateDots(currentSlideIndex);
        };

        const restartAutoRotate = () => {
            if (autoRotateInterval) {
                clearInterval(autoRotateInterval);
            }

            autoRotateInterval = setInterval(rotateSlides, 7200);
        };

        updateDots(0);
        restartAutoRotate();

        const projectsStage = document.querySelector(".projects-stage");

        if (projectsStage) {
            let touchStartX = 0;
            let touchStartY = 0;

            projectsStage.addEventListener("mouseenter", () => {
                if (autoRotateInterval) {
                    clearInterval(autoRotateInterval);
                }
            });

            projectsStage.addEventListener("mouseleave", () => {
                restartAutoRotate();
            });

            projectsStage.addEventListener(
                "touchstart",
                (event) => {
                    const touch = event.changedTouches[0];
                    touchStartX = touch.clientX;
                    touchStartY = touch.clientY;
                },
                { passive: true }
            );

            projectsStage.addEventListener(
                "touchend",
                (event) => {
                    const touch = event.changedTouches[0];
                    const deltaX = touch.clientX - touchStartX;
                    const deltaY = touch.clientY - touchStartY;

                    if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY)) {
                        if (deltaX < 0) {
                            goToSlide(currentSlideIndex === 1 ? 0 : 1);
                        } else {
                            goToSlide(currentSlideIndex === 0 ? 1 : 0);
                        }
                    }
                },
                { passive: true }
            );
        }

        projectDots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                goToSlide(index);
            });
        });
    }

    if (contactForm && contactStatus) {
        (() => {
            const submitButton = contactForm.querySelector(".submit-btn");
            const csrfTokenInput = contactForm.querySelector('input[name="csrf_token"]');
            const formStartInput = contactForm.querySelector('input[name="form_start"]');

            const clearStatus = () => {
                if (statusTimeout) {
                    clearTimeout(statusTimeout);
                    statusTimeout = null;
                }

                contactStatus.hidden = true;
                contactStatus.textContent = "";
                contactStatus.className = "form-status";
            };

            const showStatus = (type, text) => {
                clearStatus();
                contactStatus.hidden = false;
                contactStatus.className = `form-status form-status--${type}`;
                contactStatus.textContent = text;

                statusTimeout = setTimeout(() => {
                    clearStatus();
                }, 4000);
            };

            const clearEmptyFieldStatesLater = () => {
                if (emptyFieldsTimeout) {
                    clearTimeout(emptyFieldsTimeout);
                    emptyFieldsTimeout = null;
                }

                emptyFieldsTimeout = setTimeout(() => {
                    [[nameInput, nameError], [emailInput, emailError], [messageInput, messageError]].forEach(
                        ([input, errorElement]) => {
                            if (input && input.value.trim() === "") {
                                clearFieldState(input, errorElement);
                            }
                        }
                    );
                }, 4000);
            };

            contactForm.addEventListener("submit", async (event) => {
                event.preventDefault();
                clearStatus();

                const isNameValid = validateName(true);
                const isEmailValid = validateEmail(true);
                const isMessageValid = validateMessage(true);

                if (!isNameValid || !isEmailValid || !isMessageValid) {
                    clearEmptyFieldStatesLater();
                    return;
                }

                try {
                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.textContent = "Sending...";
                    }

                    const formData = new FormData(contactForm);

                    const response = await fetch(contactForm.action, {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            Accept: "application/json"
                        }
                    });

                    const result = await response.json().catch(() => null);

                    if (!response.ok || !result?.success) {
                        showStatus(
                            "error",
                            result?.message || "Something went wrong. Please try again later."
                        );
                        return;
                    }

                    showStatus(
                        "success",
                        result.message || "Your message has been sent successfully."
                    );

                    contactForm.reset();

                    nameTouched = false;
                    emailTouched = false;
                    messageTouched = false;

                    [[nameInput, nameError], [emailInput, emailError], [messageInput, messageError]].forEach(
                        ([input, errorElement]) => {
                            clearFieldState(input, errorElement);
                        }
                    );

                    if (csrfTokenInput && result.new_csrf_token) {
                        csrfTokenInput.value = result.new_csrf_token;
                    }

                    if (formStartInput) {
                        formStartInput.value = Math.floor(Date.now() / 1000).toString();
                    }
                } catch {
                    showStatus("error", "Something went wrong. Please try again later.");
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = "Send Message";
                    }
                }
            });
        })();
    }
});
/* ==========================================================================
   «Пик» — небольшие улучшения интерфейса без библиотек
   ========================================================================== */

(function () {
  "use strict";

  var doc = document;
  var prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---- Появление блоков при скролле --------------------------------------- */

  var revealItems = Array.prototype.slice.call(doc.querySelectorAll("[data-reveal]"));

  if ("IntersectionObserver" in window && revealItems.length && !prefersReduced) {
    var revealObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -30px 0px" }
    );

    revealItems.forEach(function (element) {
      revealObserver.observe(element);
    });
  } else {
    revealItems.forEach(function (element) {
      element.classList.add("is-revealed");
    });
  }

  /* ---- Анимация маршрута «Как учим» --------------------------------------- */

  var stepsGrids = Array.prototype.slice.call(doc.querySelectorAll("[data-steps]"));

  if (stepsGrids.length) {
    if ("IntersectionObserver" in window && !prefersReduced) {
      var stepsObserver = new IntersectionObserver(
        function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-active");
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.25 }
      );
      stepsGrids.forEach(function (grid) {
        stepsObserver.observe(grid);
      });
    } else {
      stepsGrids.forEach(function (grid) {
        grid.classList.add("is-active");
      });
    }
  }

  /* ---- Тень у публичной шапки при скролле --------------------------------- */

  var pubHeader = doc.querySelector(".pub-header");

  if (pubHeader) {
    var onScroll = function () {
      pubHeader.classList.toggle("is-scrolled", window.scrollY > 12);
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ---- Кнопка «Наверх» на публичных страницах ------------------------------ */

  var toTopButton = doc.querySelector("[data-to-top]");

  if (toTopButton) {
    var toggleToTop = function () {
      toTopButton.classList.toggle("is-visible", window.scrollY > 560);
    };

    window.addEventListener("scroll", toggleToTop, { passive: true });

    toTopButton.addEventListener("click", function (event) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: prefersReduced ? "auto" : "smooth" });

      if (window.location.hash === "#top" && window.history.replaceState) {
        window.history.replaceState(null, "", window.location.pathname + window.location.search);
      }
    });

    toggleToTop();
  }

  /* ---- Демо-доступ на странице входа -------------------------------------- */

  var demoButtons = Array.prototype.slice.call(doc.querySelectorAll(".demo-account"));
  var loginForm = doc.querySelector('form[action="/login"]');

  if (demoButtons.length && loginForm) {
    var emailInput = loginForm.querySelector('input[name="email"]');
    var passwordInput = loginForm.querySelector('input[name="password"]');

    demoButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        if (!emailInput || !passwordInput) {
          return;
        }

        emailInput.value = button.dataset.demoEmail || "";
        passwordInput.value = button.dataset.demoPassword || "";

        demoButtons.forEach(function (other) {
          other.classList.toggle("is-used", other === button);
        });

        emailInput.dispatchEvent(new Event("input", { bubbles: true }));
        passwordInput.dispatchEvent(new Event("input", { bubbles: true }));

        // Возвращаем пользователя к полям авторизации после нажатия «Подставить».
        loginForm.scrollIntoView({
          behavior: prefersReduced ? "auto" : "smooth",
          block: "center"
        });
        window.setTimeout(function () {
          emailInput.focus({ preventScroll: true });
        }, prefersReduced ? 0 : 450);
      });
    });
  }

  /* ---- Переключатель «группе / лично ученику» ------------------------------ */

  var messageForm = doc.querySelector("[data-message-form]");

  if (messageForm) {
    var typeSelect = messageForm.querySelector("[data-recipient-type]");
    var recipientFields = Array.prototype.slice.call(messageForm.querySelectorAll("[data-recipient-field]"));

    var syncRecipientFields = function () {
      if (!typeSelect) {
        return;
      }
      var type = typeSelect.value;
      recipientFields.forEach(function (field) {
        field.hidden = field.dataset.recipientField !== type;
      });
    };

    if (typeSelect) {
      typeSelect.addEventListener("change", syncRecipientFields);
      syncRecipientFields();
    }
  }

  /* ---- Поля формы создания пользователя по роли ---------------------------- */

  var userForm = doc.querySelector("[data-user-form]");

  if (userForm) {
    var roleSelect = userForm.querySelector("[data-role-select]");
    var roleFields = Array.prototype.slice.call(userForm.querySelectorAll("[data-role-field]"));

    var syncRoleFields = function () {
      if (!roleSelect) {
        return;
      }
      var role = roleSelect.value;
      roleFields.forEach(function (field) {
        field.hidden = field.dataset.roleField !== role;
      });
    };

    if (roleSelect) {
      roleSelect.addEventListener("change", syncRoleFields);
      syncRoleFields();
    }

    var createParentToggle = userForm.querySelector("[data-create-parent-toggle]");
    var parentLinkFields = userForm.querySelector("[data-parent-fields]");
    var existingParentSelect = userForm.querySelector("[data-existing-parent]");

    var syncParentFields = function () {
      var creating = !!(createParentToggle && createParentToggle.checked);
      if (parentLinkFields) {
        parentLinkFields.hidden = !creating;
      }
      // Нельзя одновременно создать нового родителя и выбрать существующего.
      if (existingParentSelect) {
        existingParentSelect.disabled = creating;
        if (creating) {
          existingParentSelect.value = "0";
        }
      }
    };

    if (createParentToggle) {
      createParentToggle.addEventListener("change", syncParentFields);
      syncParentFields();
    }
  }

  /* ---- Форма выставления счёта: родитель → ребёнок → курс ----------------- */

  var paymentForm = doc.querySelector("[data-payment-form]");

  if (paymentForm) {
    var payParent = paymentForm.querySelector("[data-payment-parent]");
    var payChild = paymentForm.querySelector("[data-payment-child]");
    var payCourse = paymentForm.querySelector("[data-payment-course]");

    var syncChildren = function (resetValue) {
      if (!payParent || !payChild) {
        return;
      }

      var parentId = payParent.value;
      var keepSelected = false;

      Array.prototype.forEach.call(payChild.options, function (option) {
        if (!option.value) {
          option.textContent = parentId ? "Выберите ребёнка" : "Сначала выберите родителя";
          option.hidden = false;
          option.disabled = false;
          return;
        }

        var parents = (option.dataset.parents || "").split(",").filter(Boolean);
        var allowed = parentId !== "" && parents.indexOf(parentId) !== -1;
        option.hidden = !allowed;
        option.disabled = !allowed;

        if (option.selected && allowed && !resetValue) {
          keepSelected = true;
        }
      });

      if (resetValue || !keepSelected) {
        payChild.value = "";
      }
    };

    var syncCourses = function (resetValue) {
      if (!payChild || !payCourse) {
        return;
      }

      var childOption = payChild.options[payChild.selectedIndex];
      var groups = childOption && childOption.value
        ? (childOption.dataset.groups || "").split(",").filter(Boolean)
        : [];
      var keepSelected = false;

      Array.prototype.forEach.call(payCourse.options, function (option) {
        if (option.value === "0") {
          option.hidden = false;
          option.disabled = false;
          return;
        }

        var allowed = groups.indexOf(option.value) !== -1;
        option.hidden = !allowed;
        option.disabled = !allowed;

        if (option.selected && allowed && !resetValue) {
          keepSelected = true;
        }
      });

      if (resetValue || !keepSelected) {
        payCourse.value = "0";
      }
    };

    if (payParent && payChild) {
      syncChildren(false);
      syncCourses(false);

      payParent.addEventListener("change", function () {
        syncChildren(true);
        syncCourses(true);
      });

      payChild.addEventListener("change", function () {
        syncCourses(true);
      });
    }
  }

  /* ---- Модальное окно заявки на консультацию ------------------------------- */

  var leadModal = doc.querySelector("[data-lead-modal]");

  if (leadModal) {
    var leadDialog = leadModal.querySelector(".lead-modal__dialog");
    var leadForm = leadModal.querySelector("[data-lead-form]");
    var leadSuccess = leadModal.querySelector("[data-lead-success]");
    var leadSubmit = leadModal.querySelector("[data-lead-submit]");
    var leadGeneralError = leadModal.querySelector("[data-lead-general-error]");
    var leadOpeners = Array.prototype.slice.call(doc.querySelectorAll("[data-lead-open]"));
    var leadCloseEls = Array.prototype.slice.call(leadModal.querySelectorAll("[data-lead-close]"));
    var leadSubmitHtml = leadSubmit ? leadSubmit.innerHTML : "";
    var lastLeadFocus = null;

    var leadNameInput = leadForm ? leadForm.querySelector('input[name="name"]') : null;
    var leadPhoneInput = leadForm ? leadForm.querySelector('input[name="phone"]') : null;
    var leadSubjectSelect = leadForm ? leadForm.querySelector('select[name="subject"]') : null;
    var leadConsentInput = leadForm ? leadForm.querySelector('input[name="consent"]') : null;
    var leadCommentInput = leadForm ? leadForm.querySelector('textarea[name="comment"]') : null;

    var leadFormatPhone = function (raw) {
      var digits = String(raw || "").replace(/\D/g, "");
      if (!digits) {
        return "";
      }
      if (digits.charAt(0) === "8") {
        digits = "7" + digits.slice(1);
      }
      if (digits.charAt(0) !== "7") {
        digits = "7" + digits;
      }
      digits = digits.slice(0, 11);
      var result = "+7";
      if (digits.length > 1) {
        result += " (" + digits.slice(1, 4);
      }
      if (digits.length >= 5) {
        result += ") " + digits.slice(4, 7);
      }
      if (digits.length >= 8) {
        result += "-" + digits.slice(7, 9);
      }
      if (digits.length >= 10) {
        result += "-" + digits.slice(9, 11);
      }
      return result;
    };

    var setLeadError = function (name, message) {
      var field = leadModal.querySelector('[data-lead-field="' + name + '"]');
      var error = leadModal.querySelector('[data-lead-error="' + name + '"]');
      if (error) {
        error.textContent = message || "";
      }
      if (field) {
        var control = field.querySelector("input, select, textarea");
        if (control) {
          if (message) {
            control.setAttribute("aria-invalid", "true");
          } else {
            control.removeAttribute("aria-invalid");
          }
        }
      }
    };

    var clearLeadErrors = function () {
      Array.prototype.slice.call(leadModal.querySelectorAll("[data-lead-error]")).forEach(function (el) {
        el.textContent = "";
      });
      Array.prototype.slice.call(leadModal.querySelectorAll(".lead-field")).forEach(function (field) {
        var control = field.querySelector("input, select, textarea");
        if (control) {
          control.removeAttribute("aria-invalid");
        }
      });
      if (leadGeneralError) {
        leadGeneralError.textContent = "";
        leadGeneralError.hidden = true;
      }
    };

    var focusLeadSuccess = function () {
      if (!leadSuccess) {
        return;
      }
      leadSuccess.setAttribute("tabindex", "-1");
      window.setTimeout(function () {
        leadSuccess.focus({ preventScroll: true });
      }, 60);
    };

    var showLeadSuccess = function (lead) {
      if (!leadSuccess || !leadForm) {
        return;
      }
      var nameEl = leadSuccess.querySelector("[data-lead-done-name]");
      var phoneEl = leadSuccess.querySelector("[data-lead-done-phone]");
      if (nameEl) {
        nameEl.textContent = (lead && lead.name) || "—";
      }
      if (phoneEl) {
        phoneEl.textContent = (lead && lead.phone) || "—";
      }
      leadForm.hidden = true;
      leadSuccess.hidden = false;
      focusLeadSuccess();
    };

    var openLeadModal = function (subject, trigger, skipReset) {
      lastLeadFocus = trigger || doc.activeElement;
      clearLeadErrors();

      if (leadForm && leadSuccess && !leadSuccess.hidden) {
        leadSuccess.hidden = true;
        leadForm.hidden = false;
      }

      if (leadForm && !skipReset) {
        leadForm.reset();
        clearLeadErrors();
        if (leadSubjectSelect) {
          var canSelect = subject && Array.prototype.some.call(leadSubjectSelect.options, function (option) {
            return option.value === subject;
          });
          leadSubjectSelect.value = canSelect ? subject : "";
        }
      }

      leadModal.hidden = false;
      leadModal.setAttribute("aria-hidden", "false");
      doc.body.classList.add("modal-open");

      window.setTimeout(function () {
        if (leadForm && !leadForm.hidden && leadNameInput) {
          leadNameInput.focus({ preventScroll: true });
        } else if (leadDialog) {
          leadDialog.focus({ preventScroll: true });
        }
      }, 70);
    };

    var closeLeadModal = function () {
      if (leadModal.hidden) {
        return;
      }
      leadModal.hidden = true;
      leadModal.setAttribute("aria-hidden", "true");
      doc.body.classList.remove("modal-open");

      if (lastLeadFocus && typeof lastLeadFocus.focus === "function") {
        lastLeadFocus.focus({ preventScroll: true });
      }
    };

    leadOpeners.forEach(function (button) {
      button.addEventListener("click", function (event) {
        event.preventDefault();
        openLeadModal(button.dataset.leadSubject || "", button, false);
      });
    });

    leadCloseEls.forEach(function (el) {
      el.addEventListener("click", closeLeadModal);
    });

    if (leadModal.querySelector("[data-lead-again]")) {
      leadModal.querySelector("[data-lead-again]").addEventListener("click", function () {
        if (!leadForm || !leadSuccess) {
          return;
        }
        leadSuccess.hidden = true;
        leadForm.hidden = false;
        leadForm.reset();
        clearLeadErrors();
        if (leadSubjectSelect) {
          leadSubjectSelect.value = "";
        }
        if (leadNameInput) {
          leadNameInput.focus({ preventScroll: true });
        }
      });
    }

    if (leadPhoneInput) {
      leadPhoneInput.addEventListener("input", function () {
        var formatted = leadFormatPhone(leadPhoneInput.value);
        if (formatted !== leadPhoneInput.value) {
          leadPhoneInput.value = formatted;
        }
        setLeadError("phone", "");
      });
    }

    if (leadNameInput) {
      leadNameInput.addEventListener("input", function () {
        setLeadError("name", "");
      });
    }

    if (leadConsentInput) {
      leadConsentInput.addEventListener("change", function () {
        setLeadError("consent", "");
      });
    }

    if (leadCommentInput) {
      leadCommentInput.addEventListener("input", function () {
        setLeadError("comment", "");
      });
    }

    doc.addEventListener("keydown", function (event) {
      if (leadModal.hidden) {
        return;
      }

      if (event.key === "Escape") {
        event.preventDefault();
        closeLeadModal();
        return;
      }

      if (event.key !== "Tab" || !leadDialog) {
        return;
      }

      var focusable = Array.prototype.slice.call(
        leadDialog.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])')
      ).filter(function (el) {
        return el.offsetParent !== null;
      });

      if (!focusable.length) {
        return;
      }

      var first = focusable[0];
      var last = focusable[focusable.length - 1];

      if (event.shiftKey && (doc.activeElement === first || doc.activeElement === leadDialog)) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && doc.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });

    if (leadForm) {
      leadForm.addEventListener("submit", function (event) {
        event.preventDefault();
        clearLeadErrors();

        var errors = {};
        var nameValue = leadNameInput ? leadNameInput.value.trim() : "";
        var phoneValue = leadPhoneInput ? leadPhoneInput.value.trim() : "";
        var digits = phoneValue.replace(/\D/g, "");
        var commentValue = leadCommentInput ? leadCommentInput.value.trim() : "";

        if (nameValue.length < 2) {
          errors.name = "Укажите имя — минимум 2 символа.";
        }
        if (digits.length !== 11) {
          errors.phone = "Введите телефон в формате +7 (999) 123-45-67.";
        }
        if (commentValue.length > 1000) {
          errors.comment = "Комментарий — не более 1000 символов.";
        }
        if (!leadConsentInput || !leadConsentInput.checked) {
          errors.consent = "Нужно согласие на обработку персональных данных.";
        }

        if (Object.keys(errors).length) {
          Object.keys(errors).forEach(function (key) {
            setLeadError(key, errors[key]);
          });
          var firstInvalidField = leadModal.querySelector('[data-lead-error="' + Object.keys(errors)[0] + '"]');
          var invalidControl = firstInvalidField ? firstInvalidField.closest(".lead-field").querySelector("input, select, textarea") : null;
          if (invalidControl) {
            invalidControl.focus({ preventScroll: true });
          }
          return;
        }

        if (leadSubmit) {
          leadSubmit.disabled = true;
          leadSubmit.classList.add("is-loading");
          leadSubmit.innerHTML = '<span class="spinner" aria-hidden="true"></span><span>Отправляем…</span>';
        }

        fetch(leadForm.action, {
          method: "POST",
          body: new FormData(leadForm),
          headers: {
            "X-Requested-With": "fetch",
            "Accept": "application/json"
          }
        })
          .then(function (response) {
            return response.json().then(function (data) {
              return { status: response.status, data: data };
            }).catch(function () {
              return { status: response.status, data: { ok: false, message: "Сервер вернул неожиданный ответ. Попробуйте ещё раз." } };
            });
          })
          .then(function (result) {
            if (result.data && result.data.ok) {
              showLeadSuccess(result.data.lead || {});
              return;
            }

            var serverErrors = (result.data && result.data.errors) || {};
            if (Object.keys(serverErrors).length) {
              Object.keys(serverErrors).forEach(function (key) {
                setLeadError(key, serverErrors[key]);
              });
              var firstInvalid = leadModal.querySelector('[data-lead-error="' + Object.keys(serverErrors)[0] + '"]');
              var control = firstInvalid ? firstInvalid.closest(".lead-field").querySelector("input, select, textarea") : null;
              if (control) {
                control.focus({ preventScroll: true });
              }
              return;
            }

            if (leadGeneralError) {
              leadGeneralError.textContent = (result.data && result.data.message) || "Не удалось отправить заявку. Попробуйте ещё раз.";
              leadGeneralError.hidden = false;
            }
          })
          .catch(function () {
            if (leadGeneralError) {
              leadGeneralError.textContent = "Ошибка сети. Проверьте подключение и попробуйте ещё раз.";
              leadGeneralError.hidden = false;
            }
          })
          .finally(function () {
            if (leadSubmit) {
              leadSubmit.disabled = false;
              leadSubmit.classList.remove("is-loading");
              leadSubmit.innerHTML = leadSubmitHtml;
            }
          });
      });
    }

    // Открытие после обычной отправки формы без JS: /?lead=form или /?lead=done
    var leadAuto = leadModal.dataset.leadAutoopen || "";
    if (leadAuto === "done") {
      openLeadModal("", null, true);
      showLeadSuccess({
        name: leadModal.dataset.leadDoneName || "",
        phone: leadModal.dataset.leadDonePhone || ""
      });
    } else if (leadAuto === "form") {
      openLeadModal("", null, true);
    }
  }

  /* ---- Планер расписания: неделя / месяц без перезагрузки страницы -------- */

  var plannerRoot = doc.querySelector("[data-planner]");

  if (plannerRoot) {
    var plannerDataEl = plannerRoot.querySelector("[data-planner-data]");
    var plannerStage = plannerRoot.querySelector("[data-planner-stage]");
    var plannerConfig = null;

    try {
      plannerConfig = JSON.parse(plannerDataEl ? plannerDataEl.textContent : "null");
    } catch (e) {
      plannerConfig = null;
    }

    if (plannerConfig && plannerStage) {
      var plannerBase = plannerConfig.baseUrl || "/";
      var plannerToday = plannerConfig.today;
      var plannerRole = plannerConfig.role || "";
      var plannerIcons = plannerConfig.icons || {};
      var plannerMonthsGen = plannerConfig.monthsGen || [];
      var plannerMonthsNom = plannerConfig.monthsNom || [];
      var plannerMonthsShort = plannerConfig.monthsShort || [];
      var plannerWeekdays = plannerConfig.weekdays || ["Пн", "Вт", "Ср", "Чт", "Пт", "Сб", "Вс"];
      var plannerLessons = plannerConfig.lessons || [];

      var plannerState = {
        view: plannerConfig.view === "month" ? "month" : "week",
        weekStart: plannerConfig.weekStart,
        monthStart: plannerConfig.monthStart
      };

      var plannerAnimating = false;
      var plannerTimers = [];
      var plannerAnimClasses = ["is-leave-next", "is-enter-next", "is-leave-prev", "is-enter-prev", "is-leave-up", "is-enter-up", "is-leave-down", "is-enter-down"];

      var plPad = function (value) {
        return value < 10 ? "0" + value : String(value);
      };

      var plParse = function (dateStr) {
        var parts = String(dateStr).split("-");
        return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      };

      var plFormat = function (date) {
        return date.getFullYear() + "-" + plPad(date.getMonth() + 1) + "-" + plPad(date.getDate());
      };

      var plAddDays = function (dateStr, days) {
        var date = plParse(dateStr);
        date.setDate(date.getDate() + days);
        return plFormat(date);
      };

      var plAddMonths = function (dateStr, months) {
        var date = plParse(dateStr);
        return plFormat(new Date(date.getFullYear(), date.getMonth() + months, 1));
      };

      var plWeekdayIndex = function (dateStr) {
        return (plParse(dateStr).getDay() + 6) % 7;
      };

      var plStartOfWeek = function (dateStr) {
        return plAddDays(dateStr, -plWeekdayIndex(dateStr));
      };

      var plStartOfMonth = function (dateStr) {
        return String(dateStr).slice(0, 7) + "-01";
      };

      var plDaysInMonth = function (dateStr) {
        var parts = String(dateStr).split("-");
        return new Date(Number(parts[0]), Number(parts[1]), 0).getDate();
      };

      var plPlural = function (number, forms) {
        var abs = Math.abs(number) % 100;
        var last = abs % 10;
        if (abs > 10 && abs < 20) {
          return forms[2];
        }
        if (last > 1 && last < 5) {
          return forms[1];
        }
        if (last === 1) {
          return forms[0];
        }
        return forms[2];
      };

      var plEsc = function (value) {
        return String(value === null || value === undefined ? "" : value).replace(/[&<>"']/g, function (ch) {
          return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[ch];
        });
      };

      var plIcon = function (name) {
        return plannerIcons[name] || "";
      };

      var plWeekLabel = function (weekStart) {
        var weekEnd = plAddDays(weekStart, 6);
        var startDate = plParse(weekStart);
        var endDate = plParse(weekEnd);
        var startMonth = plannerMonthsGen[startDate.getMonth()] || "";
        var endMonth = plannerMonthsGen[endDate.getMonth()] || "";
        var startYear = startDate.getFullYear();
        var endYear = endDate.getFullYear();

        if (weekStart.slice(0, 7) === weekEnd.slice(0, 7)) {
          return startDate.getDate() + "–" + endDate.getDate() + " " + startMonth + " " + startYear;
        }
        if (startYear === endYear) {
          return startDate.getDate() + " " + startMonth + " – " + endDate.getDate() + " " + endMonth + " " + startYear;
        }
        return startDate.getDate() + " " + startMonth + " " + startYear + " – " + endDate.getDate() + " " + endMonth + " " + endYear;
      };

      var plTodayWeekStart = plStartOfWeek(plannerToday);

      var plWeekUrl = function (weekStart) {
        return weekStart === plTodayWeekStart ? plannerBase : plannerBase + "?week=" + weekStart;
      };

      var plMonthUrl = function (monthStart) {
        var key = String(monthStart).slice(0, 7);
        return plannerBase + "?view=month" + (key === plannerToday.slice(0, 7) ? "" : "&month=" + key);
      };

      var plWeekStartForMonth = function (monthStart) {
        return monthStart.slice(0, 7) === plannerToday.slice(0, 7) ? plTodayWeekStart : plStartOfWeek(monthStart);
      };

      var plGroupByDate = function () {
        var map = {};
        plannerLessons.forEach(function (lesson) {
          if (!map[lesson.date]) {
            map[lesson.date] = [];
          }
          map[lesson.date].push(lesson);
        });
        return map;
      };

      var plLessonCard = function (lesson, isToday) {
        var html = '<article class="planner-lesson ' + plEsc(lesson.color) + (isToday ? " is-today" : "") + '">';
        html += '<div class="planner-lesson__top">';
        html += '<span class="planner-lesson__time">' + plIcon("clock") + " " + plEsc(lesson.time) + "</span>";
        html += '<span class="subject-tag ' + plEsc(lesson.color) + '">' + plEsc(lesson.subject) + "</span>";
        html += "</div>";
        html += '<h3 class="planner-lesson__title">' + plEsc(lesson.title) + "</h3>";
        html += '<p class="planner-lesson__meta"><span>' + plEsc(lesson.group) + "</span>";
        if (lesson.teacher) {
          html += '<span class="planner-lesson__teacher">' + plEsc(lesson.teacher) + "</span>";
        }
        html += "</p>";
        if (lesson.child) {
          html += '<span class="planner-lesson__child">' + plIcon("users") + " " + plEsc(lesson.child) + "</span>";
        }
        html += '<div class="planner-lesson__foot">';
        html += '<span class="planner-lesson__duration">' + plEsc(String(lesson.duration)) + " мин</span>";
        if (lesson.editUrl) {
          html += '<a class="planner-lesson__edit" href="' + plEsc(lesson.editUrl) + '">' + plIcon("edit") + " Изменить</a>";
        }
        html += "</div></article>";
        return html;
      };

      var plRenderWeek = function (weekStart) {
        var map = plGroupByDate();
        var weekEnd = plAddDays(weekStart, 6);
        var weekCount = 0;
        plannerLessons.forEach(function (lesson) {
          if (lesson.date >= weekStart && lesson.date <= weekEnd) {
            weekCount++;
          }
        });
        var summary = weekCount > 0
          ? weekCount + " " + plPlural(weekCount, ["занятие", "занятия", "занятий"]) + " на этой неделе"
          : "На этой неделе занятий нет";

        var html = '<div class="planner__toolbar planner__toolbar--week">';
        html += '<div class="planner__nav-group">';
        html += '<a class="planner__arrow" href="' + plEsc(plWeekUrl(plAddDays(weekStart, -7))) + '" data-planner-nav="prev-week" aria-label="Предыдущая неделя" title="Предыдущая неделя">' + plIcon("chevron-left") + "</a>";
        html += '<a class="planner__today-link" href="' + plEsc(plannerBase) + '" data-planner-today>Сегодня</a>';
        html += '<a class="planner__arrow" href="' + plEsc(plWeekUrl(plAddDays(weekStart, 7))) + '" data-planner-nav="next-week" aria-label="Следующая неделя" title="Следующая неделя">' + plIcon("chevron-right") + "</a>";
        html += "</div>";
        html += '<div class="planner__range">' + plEsc(plWeekLabel(weekStart)) + "<span>учебная неделя</span></div>";
        html += '<div class="planner__summary">' + plEsc(summary) + "</div>";
        html += "</div>";

        html += '<div class="planner__scroll"><div class="planner__grid">';
        for (var i = 0; i < 7; i++) {
          var dateKey = plAddDays(weekStart, i);
          var isToday = dateKey === plannerToday;
          var dayNumber = Number(dateKey.slice(8, 10));
          var monthShort = plannerMonthsShort[Number(dateKey.slice(5, 7)) - 1] || "";
          var dayLessons = map[dateKey] || [];
          html += '<div class="planner__day' + (isToday ? " is-today" : "") + (dayLessons.length ? "" : " is-empty") + '">';
          html += '<div class="planner__day-head">';
          html += '<span class="planner__weekday">' + plEsc(plannerWeekdays[plWeekdayIndex(dateKey)]) + "</span>";
          html += '<strong class="planner__date">' + plPad(dayNumber) + "</strong>";
          html += '<span class="planner__month">' + plEsc(monthShort) + "</span>";
          if (isToday) {
            html += '<span class="planner__today-badge">Сегодня</span>';
          }
          html += "</div>";
          html += '<div class="planner__lessons">';
          if (!dayLessons.length) {
            html += '<div class="planner__empty">' + (isToday ? "Свободный день" : "Нет занятий") + "</div>";
          } else {
            dayLessons.forEach(function (lesson) {
              html += plLessonCard(lesson, isToday);
            });
          }
          html += "</div></div>";
        }
        html += "</div></div>";
        return html;
      };

      var plMonthChip = function (lesson, tooltip) {
        var childShort = lesson.childShort || (lesson.child ? String(lesson.child).trim().split(/\s+/)[0] : "");
        var inner = '<span class="month-lesson__time">' + plEsc(lesson.time) + "</span>";
        if (childShort) {
          inner += '<span class="month-lesson__child">' + plIcon("users") + " " + plEsc(childShort) + "</span>";
        }
        inner += '<span class="month-lesson__title">' + plEsc(lesson.title) + "</span>";

        if (lesson.editUrl) {
          return '<a class="month-lesson ' + plEsc(lesson.color) + '" href="' + plEsc(lesson.editUrl) + '" title="' + plEsc(tooltip) + '">' + inner + "</a>";
        }
        return '<div class="month-lesson ' + plEsc(lesson.color) + '" title="' + plEsc(tooltip) + '">' + inner + "</div>";
      };

      var plRenderMonth = function (monthStart) {
        var map = plGroupByDate();
        var monthKey = monthStart.slice(0, 7);
        var monthNum = Number(monthStart.slice(5, 7));
        var monthYear = monthStart.slice(0, 4);
        var monthCount = 0;
        plannerLessons.forEach(function (lesson) {
          if (lesson.date.slice(0, 7) === monthKey) {
            monthCount++;
          }
        });
        var monthMeta = monthCount > 0
          ? monthCount + " " + plPlural(monthCount, ["занятие", "занятия", "занятий"]) + " в месяце"
          : "Занятий в этом месяце нет";

        var html = '<div class="planner__toolbar planner__toolbar--month">';
        html += '<div class="planner__month-heading">';
        html += '<div class="planner__month-title">' + plEsc((plannerMonthsNom[monthNum - 1] || "") + " " + monthYear) + "</div>";
        html += '<div class="planner__month-meta">' + plEsc(monthMeta) + "</div>";
        html += "</div>";
        html += '<div class="planner__nav-group">';
        html += '<a class="planner__today-link" href="' + plEsc(plMonthUrl(plStartOfMonth(plannerToday))) + '" data-planner-today>Сегодня</a>';
        html += '<a class="planner__arrow" href="' + plEsc(plMonthUrl(plAddMonths(monthStart, -1))) + '" data-planner-nav="prev-month" aria-label="Предыдущий месяц" title="Предыдущий месяц">' + plIcon("chevron-up") + "</a>";
        html += '<a class="planner__arrow" href="' + plEsc(plMonthUrl(plAddMonths(monthStart, 1))) + '" data-planner-nav="next-month" aria-label="Следующий месяц" title="Следующий месяц">' + plIcon("chevron-down") + "</a>";
        html += "</div></div>";

        var firstWeekday = plWeekdayIndex(monthStart);
        var cellsCount = Math.ceil((firstWeekday + plDaysInMonth(monthStart)) / 7) * 7;
        var gridStart = plAddDays(monthStart, -firstWeekday);

        html += '<div class="month-cal__scroll"><div class="month-cal">';
        html += '<div class="month-cal__weekdays" aria-hidden="true">';
        plannerWeekdays.forEach(function (weekdayName) {
          html += "<span>" + plEsc(weekdayName) + "</span>";
        });
        html += "</div>";
        html += '<div class="month-cal__days">';

        for (var i = 0; i < cellsCount; i++) {
          var cellKey = plAddDays(gridStart, i);
          var cellInMonth = cellKey.slice(0, 7) === monthKey;
          var cellIsToday = cellKey === plannerToday;
          var cellLessons = cellInMonth ? (map[cellKey] || []) : [];
          var visibleLessons = cellLessons.slice(0, 3);
          var hiddenCount = cellLessons.length - visibleLessons.length;
          var cellDay = Number(cellKey.slice(8, 10));
          var cellMonthName = plannerMonthsGen[Number(cellKey.slice(5, 7)) - 1] || "";

          html += '<div class="month-day' + (cellInMonth ? "" : " is-outside") + (cellIsToday ? " is-today" : "") + (cellLessons.length ? " has-lessons" : "") + '" data-date="' + plEsc(cellKey) + '">';
          html += '<div class="month-day__head">';
          html += '<a class="month-day__num" href="' + plEsc(plWeekUrl(plStartOfWeek(cellKey))) + '" data-planner-open-week="' + plEsc(cellKey) + '" aria-label="Открыть неделю с ' + plEsc(cellDay + " " + cellMonthName) + '"' + (cellIsToday ? ' title="Сегодня — открыть неделю"' : "") + ">" + cellDay + "</a>";
          html += "</div>";

          if (visibleLessons.length) {
            html += '<div class="month-day__lessons">';
            visibleLessons.forEach(function (lesson) {
              var tooltip = lesson.time + " · " + lesson.subject + " · " + lesson.title + " · " + lesson.group
                + (lesson.teacher ? " · " + lesson.teacher : "")
                + (lesson.child ? " · " + lesson.child : "");
              html += plMonthChip(lesson, tooltip);
            });
            if (hiddenCount > 0) {
              html += '<a class="month-day__more" href="' + plEsc(plWeekUrl(plStartOfWeek(cellKey))) + '" data-planner-more="' + plEsc(cellKey) + '">+ ещё ' + hiddenCount + "</a>";
            }
            html += "</div>";
          }
          html += "</div>";
        }

        html += "</div></div></div>";
        return html;
      };

      var plUpdateHeadings = function () {
        var heading = doc.querySelector("[data-planner-heading]");
        if (heading) {
          var title = plannerState.view === "month" ? heading.getAttribute("data-month-title") : heading.getAttribute("data-week-title");
          if (title) {
            heading.textContent = title;
          }
        }
        var subheading = doc.querySelector("[data-planner-subheading]");
        if (subheading) {
          var sub = plannerState.view === "month" ? subheading.getAttribute("data-month-sub") : subheading.getAttribute("data-week-sub");
          if (sub) {
            subheading.textContent = sub;
          }
        }
        Array.prototype.forEach.call(plannerRoot.querySelectorAll("[data-planner-view-btn]"), function (button) {
          var isActive = button.getAttribute("data-planner-view-btn") === plannerState.view;
          button.classList.toggle("is-active", isActive);
          button.setAttribute("aria-selected", isActive ? "true" : "false");
        });
      };

      var plUpdateViewLinks = function () {
        var weekButton = plannerRoot.querySelector('[data-planner-view-btn="week"]');
        var monthButton = plannerRoot.querySelector('[data-planner-view-btn="month"]');
        if (weekButton) {
          weekButton.setAttribute("href", plannerState.view === "month"
            ? plWeekUrl(plWeekStartForMonth(plannerState.monthStart))
            : plWeekUrl(plannerState.weekStart));
        }
        if (monthButton) {
          monthButton.setAttribute("href", plannerState.view === "month"
            ? plMonthUrl(plannerState.monthStart)
            : plMonthUrl(plannerState.weekStart === plTodayWeekStart ? plStartOfMonth(plannerToday) : plStartOfMonth(plannerState.weekStart)));
        }
      };

      var plRenderCurrent = function () {
        plannerStage.innerHTML = plannerState.view === "month"
          ? plRenderMonth(plannerState.monthStart)
          : plRenderWeek(plannerState.weekStart);
        plannerRoot.setAttribute("data-planner-view", plannerState.view);
        plUpdateHeadings();
        plUpdateViewLinks();
      };

      var plUpdateHistory = function () {
        var url = plannerState.view === "month"
          ? plMonthUrl(plannerState.monthStart)
          : plWeekUrl(plannerState.weekStart);
        try {
          window.history.pushState({ planner: true }, "", url);
        } catch (e) {}
      };

      var plClearAnimation = function () {
        plannerTimers.forEach(function (timerId) {
          window.clearTimeout(timerId);
        });
        plannerTimers = [];
        plannerAnimClasses.forEach(function (cls) {
          plannerStage.classList.remove(cls);
        });
        plannerStage.removeAttribute("aria-busy");
        plannerAnimating = false;
      };

      var plAnimateTo = function (direction, renderFn) {
        if (plannerAnimating) {
          return;
        }
        if (prefersReduced) {
          renderFn();
          return;
        }
        plClearAnimation();
        plannerAnimating = true;
        plannerStage.setAttribute("aria-busy", "true");
        plannerStage.classList.add("is-leave-" + direction);

        var leaveTimer = window.setTimeout(function () {
          renderFn();
          plannerStage.classList.remove("is-leave-" + direction);
          // Принудительно перезапускаем анимацию появления.
          void plannerStage.offsetWidth;
          plannerStage.classList.add("is-enter-" + direction);

          var enterTimer = window.setTimeout(function () {
            plannerStage.classList.remove("is-enter-" + direction);
            plannerStage.removeAttribute("aria-busy");
            plannerAnimating = false;
          }, 360);
          plannerTimers.push(enterTimer);
        }, 200);
        plannerTimers.push(leaveTimer);
      };

      var plGoWeek = function (targetWeek, forcedDirection) {
        targetWeek = plStartOfWeek(targetWeek);
        if (plannerState.view === "week" && plannerState.weekStart === targetWeek) {
          return;
        }
        var direction = forcedDirection || (targetWeek < plannerState.weekStart ? "prev" : "next");
        plAnimateTo(direction, function () {
          plannerState.view = "week";
          plannerState.weekStart = targetWeek;
          plRenderCurrent();
          plUpdateHistory();
        });
      };

      var plGoMonth = function (targetMonth, forcedDirection) {
        targetMonth = plStartOfMonth(targetMonth);
        if (plannerState.view === "month" && plannerState.monthStart === targetMonth) {
          return;
        }
        var direction = forcedDirection || (targetMonth < plannerState.monthStart ? "up" : "down");
        plAnimateTo(direction, function () {
          plannerState.view = "month";
          plannerState.monthStart = targetMonth;
          plRenderCurrent();
          plUpdateHistory();
        });
      };

      plannerRoot.addEventListener("click", function (event) {
        var target = event.target && event.target.closest
          ? event.target.closest("[data-planner-nav], [data-planner-today], [data-planner-view-btn], [data-planner-open-week], [data-planner-more]")
          : null;

        if (!target || !plannerRoot.contains(target)) {
          return;
        }

        var viewBtn = target.closest("[data-planner-view-btn]");
        if (viewBtn) {
          event.preventDefault();
          var targetView = viewBtn.getAttribute("data-planner-view-btn");
          if (targetView === plannerState.view || plannerAnimating) {
            return;
          }
          if (targetView === "month") {
            var monthTarget = plannerState.view === "week"
              ? (plannerState.weekStart === plTodayWeekStart ? plStartOfMonth(plannerToday) : plStartOfMonth(plannerState.weekStart))
              : plannerState.monthStart;
            plAnimateTo("down", function () {
              plannerState.view = "month";
              plannerState.monthStart = plStartOfMonth(monthTarget);
              plRenderCurrent();
              plUpdateHistory();
            });
          } else {
            var weekTarget = plWeekStartForMonth(plannerState.monthStart);
            plAnimateTo("up", function () {
              plannerState.view = "week";
              plannerState.weekStart = weekTarget;
              plRenderCurrent();
              plUpdateHistory();
            });
          }
          return;
        }

        var nav = target.getAttribute("data-planner-nav");
        if (nav) {
          event.preventDefault();
          if (nav === "prev-week") {
            plGoWeek(plAddDays(plannerState.view === "week" ? plannerState.weekStart : plWeekStartForMonth(plannerState.monthStart), -7), "prev");
          } else if (nav === "next-week") {
            plGoWeek(plAddDays(plannerState.view === "week" ? plannerState.weekStart : plWeekStartForMonth(plannerState.monthStart), 7), "next");
          } else if (nav === "prev-month") {
            plGoMonth(plAddMonths(plannerState.view === "month" ? plannerState.monthStart : plStartOfMonth(plannerState.weekStart), -1), "up");
          } else if (nav === "next-month") {
            plGoMonth(plAddMonths(plannerState.view === "month" ? plannerState.monthStart : plStartOfMonth(plannerState.weekStart), 1), "down");
          }
          return;
        }

        if (target.hasAttribute("data-planner-today")) {
          event.preventDefault();
          if (plannerState.view === "month") {
            var todayMonth = plStartOfMonth(plannerToday);
            if (todayMonth === plannerState.monthStart) {
              return;
            }
            plGoMonth(todayMonth, todayMonth < plannerState.monthStart ? "up" : "down");
          } else {
            if (plTodayWeekStart === plannerState.weekStart) {
              return;
            }
            plGoWeek(plTodayWeekStart, plTodayWeekStart < plannerState.weekStart ? "prev" : "next");
          }
          return;
        }

        var openWeekDate = target.getAttribute("data-planner-open-week") || target.getAttribute("data-planner-more");
        if (openWeekDate) {
          event.preventDefault();
          var weekOfDate = plStartOfWeek(openWeekDate);
          if (plannerState.view === "week") {
            plGoWeek(weekOfDate);
          } else {
            plGoWeek(weekOfDate, "up");
          }
        }
      });

      window.addEventListener("popstate", function () {
        plClearAnimation();
        var params = new URLSearchParams(window.location.search);
        var view = params.get("view") === "month" ? "month" : "week";

        if (view === "month") {
          var monthParam = params.get("month");
          if (monthParam && /^(20\d{2}|2100)-(0[1-9]|1[0-2])$/.test(monthParam)) {
            plannerState.monthStart = monthParam + "-01";
          } else {
            plannerState.monthStart = plStartOfMonth(plannerToday);
          }
          plannerState.view = "month";
        } else {
          var weekParam = params.get("week");
          if (weekParam && /^\d{4}-\d{2}-\d{2}$/.test(weekParam) && plFormat(plParse(weekParam)) === weekParam) {
            plannerState.weekStart = plStartOfWeek(weekParam);
          } else {
            plannerState.weekStart = plTodayWeekStart;
          }
          plannerState.view = "week";
        }
        plRenderCurrent();
      });

      plUpdateHeadings();
      plUpdateViewLinks();
    }
  }

  /* ---- Уведомления: выпадающее окно по клику на колокольчик ---------------- */

  var notifBell = doc.querySelector("[data-notif-bell]");
  var notifDropdown = doc.querySelector("[data-notif-dropdown]");

  var openNotifDropdown = function () {
    if (!notifDropdown || !notifBell) {
      return;
    }
    notifDropdown.hidden = false;
    notifBell.setAttribute("aria-expanded", "true");
    notifBell.classList.add("is-open");
  };

  var closeNotifDropdown = function (returnFocus) {
    if (!notifDropdown || notifDropdown.hidden) {
      return;
    }
    notifDropdown.hidden = true;
    if (notifBell) {
      notifBell.setAttribute("aria-expanded", "false");
      notifBell.classList.remove("is-open");
      if (returnFocus) {
        notifBell.focus({ preventScroll: true });
      }
    }
  };

  if (notifBell && notifDropdown) {
    notifBell.addEventListener("click", function (event) {
      event.preventDefault();
      if (notifDropdown.hidden) {
        openNotifDropdown();
      } else {
        closeNotifDropdown(false);
      }
    });

    Array.prototype.forEach.call(notifDropdown.querySelectorAll("[data-notif-dropdown-close]"), function (el) {
      el.addEventListener("click", function () {
        closeNotifDropdown(true);
      });
    });

    doc.addEventListener("click", function (event) {
      if (notifDropdown.hidden) {
        return;
      }
      if (notifDropdown.contains(event.target) || notifBell.contains(event.target)) {
        return;
      }
      closeNotifDropdown(false);
    });

    doc.addEventListener("keydown", function (event) {
      if (notifDropdown.hidden) {
        return;
      }
      if (event.key === "Escape") {
        event.preventDefault();
        closeNotifDropdown(true);
      }
    });
  }

  /* ---- Уведомления: окно «Пока вас не было» при входе ---------------------- */

  var notifModal = doc.querySelector("[data-notif-modal]");

  if (notifModal) {
    var notifDialog = notifModal.querySelector(".notif-modal__dialog");
    var notifLastFocus = null;
    var notifCloseEls = Array.prototype.slice.call(notifModal.querySelectorAll("[data-notif-close]"));

    var openNotifModal = function (trigger) {
      notifLastFocus = trigger || doc.activeElement;
      notifModal.hidden = false;
      notifModal.setAttribute("aria-hidden", "false");
      doc.body.classList.add("modal-open");
      if (notifDialog) {
        window.setTimeout(function () {
          notifDialog.focus({ preventScroll: true });
        }, 60);
      }
      try {
        sessionStorage.setItem("pikNotifSeen:" + notifModal.dataset.notifUser + ":" + notifModal.dataset.notifLatest, "1");
        var seenKey = "pikNotifSeenMax:" + notifModal.dataset.notifUser;
        var latestId = parseInt(notifModal.dataset.notifLatest || "0", 10);
        if (latestId > parseInt(sessionStorage.getItem(seenKey) || "0", 10)) {
          sessionStorage.setItem(seenKey, String(latestId));
        }
      } catch (e) {}
    };

    var closeNotifModal = function () {
      if (notifModal.hidden) {
        return;
      }
      notifModal.hidden = true;
      notifModal.setAttribute("aria-hidden", "true");
      doc.body.classList.remove("modal-open");
      if (notifLastFocus && typeof notifLastFocus.focus === "function") {
        notifLastFocus.focus({ preventScroll: true });
      }
    };

    notifCloseEls.forEach(function (el) {
      el.addEventListener("click", closeNotifModal);
    });

    doc.addEventListener("keydown", function (event) {
      if (notifModal.hidden) {
        return;
      }

      if (event.key === "Escape") {
        event.preventDefault();
        closeNotifModal();
        return;
      }

      if (event.key !== "Tab" || !notifDialog) {
        return;
      }

      var focusable = Array.prototype.slice.call(
        notifDialog.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])')
      ).filter(function (el) {
        return el.offsetParent !== null;
      });

      if (!focusable.length) {
        return;
      }

      var first = focusable[0];
      var last = focusable[focusable.length - 1];

      if (event.shiftKey && (doc.activeElement === first || doc.activeElement === notifDialog)) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && doc.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });

    // Показываем окно один раз за сессию для каждого нового уведомления:
    // если пользователь уже закрыл окно, при переходе по одному из старых
    // уведомлений оно не всплывает снова, но новое событие снова покажет окно.
    var notifSeen = false;
    try {
      var latestNotifId = parseInt(notifModal.dataset.notifLatest || "0", 10);
      var maxSeenNotifId = parseInt(sessionStorage.getItem("pikNotifSeenMax:" + notifModal.dataset.notifUser) || "0", 10);
      notifSeen = maxSeenNotifId >= latestNotifId
        || sessionStorage.getItem("pikNotifSeen:" + notifModal.dataset.notifUser + ":" + notifModal.dataset.notifLatest) === "1";
    } catch (e) {}

    if (!notifSeen) {
      window.setTimeout(function () {
        openNotifModal(notifBell || null);
      }, 450);
    }
  }
})();

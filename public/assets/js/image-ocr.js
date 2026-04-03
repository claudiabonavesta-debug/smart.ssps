(() => {
  const form = document.querySelector("form[data-ocr-form]");
  if (!form) {
    return;
  }

  const isEnabled = form.getAttribute("data-ocr-form") === "1";
  const mode = (form.getAttribute("data-ocr-mode") || "browser").toLowerCase();
  const language = form.getAttribute("data-ocr-language") || "eng";
  const workerUrl = form.getAttribute("data-ocr-worker-url") || "";
  const fallbackWorkerUrl = form.getAttribute("data-ocr-fallback-worker-url") || "";
  const corePath = form.getAttribute("data-ocr-core-path") || "";
  const fallbackCorePath = form.getAttribute("data-ocr-fallback-core-path") || "";
  const langPath = form.getAttribute("data-ocr-lang-path") || "";
  const languageDataUrl = form.getAttribute("data-ocr-language-data-url") || "";
  const fallbackLangPath = form.getAttribute("data-ocr-fallback-lang-path") || "";
  const fileInput = form.querySelector("[data-ocr-input]");
  const payloadInput = form.querySelector("[data-ocr-payload]");
  const panel = form.querySelector("[data-ocr-panel]");
  const summary = form.querySelector("[data-ocr-summary]");
  const log = form.querySelector("[data-ocr-log]");
  const submitButton = form.querySelector("button[type='submit']");
  const maxFileSize = 5 * 1024 * 1024;
  const initTimeoutMs = 25000;
  const recognizeTimeoutMs = 45000;
  const disabledStorageKey = "ssps_browser_ocr_disabled";
  const knownUnsupportedHostPatterns = [/\.xo\.je$/i, /\.epizy\.com$/i, /\.rf\.gd$/i, /\.42web\.io$/i, /\.infy\.uk$/i];
  let isProcessing = false;
  let ocrDisabledState = null;
  const uiPlaceholder = "...";
  const hideOcrPanel = true;

  if (!fileInput || !payloadInput) {
    return;
  }

  const shouldMaskUiMessage = (text) => {
    const normalized = String(text || "").toLowerCase();
    if (normalized.includes("browser ocr is unavailable on this host")) {
      return true;
    }
    if (normalized.includes("upload will continue without extracted text")) {
      return true;
    }
    if (normalized.includes("bundled ocr assets")) {
      return true;
    }
    if (normalized.includes("cdn fallback assets")) {
      return true;
    }
    if (normalized.includes("timed out after")) {
      return true;
    }
    if (normalized.includes("webassembly worker initialization is not reliable")) {
      return true;
    }
    return false;
  };

  const maskUiMessage = (text) => (shouldMaskUiMessage(text) ? uiPlaceholder : text);

  const setBusy = (busy) => {
    if (!submitButton) {
      return;
    }
    if (!submitButton.dataset.label) {
      submitButton.dataset.label = submitButton.textContent || "Scan Message";
    }
    submitButton.disabled = busy;
    submitButton.textContent = busy ? "Reading Images..." : submitButton.dataset.label;
  };

  const setSummary = (text, state = "idle") => {
    if (!panel || !summary) {
      return;
    }
    if (hideOcrPanel) {
      panel.hidden = true;
      return;
    }
    panel.hidden = false;
    panel.dataset.state = state;
    summary.textContent = maskUiMessage(text);
  };

  const clearLog = () => {
    if (log) {
      log.textContent = "";
    }
  };

  const addLog = (text, state = "info") => {
    if (!log) {
      return;
    }
    const item = document.createElement("div");
    item.className = "ocr-log-item";
    item.dataset.state = state;
    item.textContent = maskUiMessage(text);
    log.appendChild(item);
  };

  const normalizeText = (text) =>
    String(text || "")
      .replace(/\r\n/g, "\n")
      .replace(/\r/g, "\n")
      .replace(/[ \t]+/g, " ")
      .replace(/\n{3,}/g, "\n\n")
      .trim();

  const errorMessage = (error) => {
    if (!error) {
      return "Browser OCR failed.";
    }
    if (typeof error === "string") {
      return error;
    }
    if (error.message) {
      return error.message;
    }
    return String(error);
  };

  const formatStatus = (status) =>
    String(status || "processing OCR")
      .replace(/_/g, " ")
      .replace(/\s+/g, " ")
      .trim()
      .replace(/^\w/, (char) => char.toUpperCase());

  const readDisabledState = () => {
    try {
      const raw = window.localStorage.getItem(disabledStorageKey);
      if (!raw) {
        return null;
      }
      const parsed = JSON.parse(raw);
      if (!parsed || typeof parsed !== "object") {
        return null;
      }
      if (typeof parsed.host === "string" && parsed.host !== "" && parsed.host !== window.location.host) {
        return null;
      }
      const reason =
        typeof parsed.reason === "string" && parsed.reason.trim() !== ""
          ? parsed.reason.trim()
          : "Browser OCR is unavailable on this host.";
      return {
        reason,
        host: typeof parsed.host === "string" ? parsed.host : window.location.host,
      };
    } catch (error) {
      return null;
    }
  };

  const saveDisabledState = (reason) => {
    const normalizedReason =
      typeof reason === "string" && reason.trim() !== ""
        ? reason.trim()
        : "Browser OCR is unavailable on this host.";
    ocrDisabledState = {
      reason: normalizedReason,
      host: window.location.host,
    };
    try {
      window.localStorage.setItem(
        disabledStorageKey,
        JSON.stringify({
          reason: normalizedReason,
          host: window.location.host,
          savedAt: new Date().toISOString(),
        })
      );
    } catch (error) {
      // Ignore storage failures and continue with the in-memory flag.
    }
  };

  const clearDisabledState = () => {
    ocrDisabledState = null;
    try {
      window.localStorage.removeItem(disabledStorageKey);
    } catch (error) {
      // Ignore storage failures.
    }
  };

  const timeoutMessage = (stage, timeoutMs) =>
    `${stage} timed out after ${Math.round(timeoutMs / 1000)} seconds.`;

  const withTimeout = (promise, timeoutMs, stage) =>
    new Promise((resolve, reject) => {
      const timer = window.setTimeout(() => {
        reject(new Error(timeoutMessage(stage, timeoutMs)));
      }, timeoutMs);

      Promise.resolve(promise).then(
        (value) => {
          window.clearTimeout(timer);
          resolve(value);
        },
        (error) => {
          window.clearTimeout(timer);
          reject(error);
        }
      );
    });

  const shouldDisableBrowserOcr = (message) =>
    /timed out|initialization|networkerror|browser ocr failed|bundled ocr assets|cdn fallback assets/i.test(
      String(message || "")
    );

  const isKnownUnsupportedHost = () =>
    knownUnsupportedHostPatterns.some((pattern) => pattern.test(window.location.host));

  const createWorkerOptions = (source) => {
    const options = {
      workerBlobURL: source.workerBlobURL,
      logger: (message) => {
        if (!message || typeof message !== "object") {
          return;
        }
        const statusText = formatStatus(message.status || "processing OCR");
        const percent =
          typeof message.progress === "number" ? ` (${Math.round(message.progress * 100)}%)` : "";
        setSummary(`${statusText}${percent}`, "running");
      },
    };

    if (source.workerPath) {
      options.workerPath = source.workerPath;
    }
    if (source.corePath) {
      options.corePath = source.corePath;
    }
    if (source.langPath) {
      options.langPath = source.langPath;
    }

    return options;
  };

  const getLanguageRegistry = () => {
    if (!window.__SSPS_OCR_LANG || typeof window.__SSPS_OCR_LANG !== "object") {
      return {};
    }
    return window.__SSPS_OCR_LANG;
  };

  const decodeBase64ToUint8Array = (value) => {
    const binary = window.atob(value);
    const length = binary.length;
    const bytes = new Uint8Array(length);
    for (let index = 0; index < length; index += 1) {
      bytes[index] = binary.charCodeAt(index);
    }
    return bytes;
  };

  const getEmbeddedLanguageData = (lang) => {
    const registry = getLanguageRegistry();
    const encoded = registry[lang];
    if (typeof encoded !== "string" || encoded === "") {
      return null;
    }

    if (!window.__SSPS_OCR_LANG_CACHE || typeof window.__SSPS_OCR_LANG_CACHE !== "object") {
      window.__SSPS_OCR_LANG_CACHE = {};
    }
    if (!window.__SSPS_OCR_LANG_CACHE[lang]) {
      window.__SSPS_OCR_LANG_CACHE[lang] = decodeBase64ToUint8Array(encoded);
    }

    return window.__SSPS_OCR_LANG_CACHE[lang];
  };

  const buildSkippedPayload = (files, reason) =>
    files.map((file, index) => ({
      index,
      name: file.name,
      text: "",
      error: "",
      skip_reason:
        reason && reason.trim() !== ""
          ? reason
          : "Browser OCR is unavailable on this host.",
      language,
      engine: "tesseract.js",
    }));

  const buildWorkerSources = () => {
    const sources = [];
    const pushSource = (label, workerPath, corePathValue, langPathValue, workerBlobURL) => {
      if (!workerPath && !corePathValue && !langPathValue) {
        return;
      }
      if (
        sources.some(
          (source) =>
            source.workerPath === workerPath &&
            source.corePath === corePathValue &&
            source.langPath === langPathValue &&
            source.workerBlobURL === workerBlobURL
        )
      ) {
        return;
      }
      sources.push({
        label,
        workerPath,
        corePath: corePathValue,
        langPath: langPathValue,
        workerBlobURL,
      });
    };

    pushSource("bundled OCR assets", workerUrl, corePath, langPath, false);
    pushSource("CDN fallback assets", fallbackWorkerUrl, fallbackCorePath, fallbackLangPath, true);

    if (sources.length === 0) {
      sources.push({
        label: "default OCR assets",
        workerPath: "",
        corePath: "",
        langPath: "",
        workerBlobURL: true,
      });
    }

    return sources;
  };

  const createWorkerWithFallback = async () => {
    const oem =
      window.Tesseract && window.Tesseract.OEM ? window.Tesseract.OEM.LSTM_ONLY : 1;
    const workerSources = buildWorkerSources();
    const failures = [];
    const embeddedLanguageData = getEmbeddedLanguageData(language);

    if (languageDataUrl && !embeddedLanguageData) {
      addLog(`Embedded OCR data was not loaded from ${languageDataUrl}.`, "warn");
    }

    for (const [index, source] of workerSources.entries()) {
      try {
        if (index > 0) {
          addLog(`Retrying OCR with ${source.label}.`, "warn");
          setSummary(`Retrying OCR with ${source.label}...`, "running");
        }
        const langs = embeddedLanguageData
          ? [{ code: language, data: embeddedLanguageData }]
          : language;
        const worker = await withTimeout(
          window.Tesseract.createWorker(
            langs,
            oem,
            createWorkerOptions(source)
          ),
          initTimeoutMs,
          `${source.label} initialization`
        );
        if (index > 0) {
          addLog(`OCR recovered using ${source.label}.`, "success");
        }
        clearDisabledState();
        return worker;
      } catch (error) {
        const message = errorMessage(error);
        failures.push(`${source.label}: ${message}`);
        addLog(`${source.label} failed: ${message}`, "error");
      }
    }

    throw new Error(failures.join(" "));
  };

  const buildFailurePayload = (files, message) =>
    files.map((file, index) => ({
      index,
      name: file.name,
      text: "",
      error: message,
      language,
      engine: "tesseract.js",
    }));

  const recognizeFiles = async (files) => {
    const payload = [];
    const worker = await createWorkerWithFallback();

    try {
      for (const [index, file] of files.entries()) {
        if (!file.type.startsWith("image/")) {
          payload.push({
            index,
            name: file.name,
            text: "",
            error: "Skipped browser OCR because the file is not an image.",
            language,
            engine: "tesseract.js",
          });
          addLog(`${file.name}: skipped because it is not an image.`, "warn");
          continue;
        }

        if (file.size > maxFileSize) {
          payload.push({
            index,
            name: file.name,
            text: "",
            error: "Skipped browser OCR because the file exceeds the 5MB upload limit.",
            language,
            engine: "tesseract.js",
          });
          addLog(`${file.name}: skipped because it is larger than 5MB.`, "warn");
          continue;
        }

        setSummary(`Reading text from image ${index + 1} of ${files.length}...`, "running");
        addLog(`${file.name}: OCR in progress...`);

        const objectUrl = URL.createObjectURL(file);
        try {
          const result = await withTimeout(
            worker.recognize(objectUrl),
            recognizeTimeoutMs,
            `${file.name} OCR`
          );
          const text = normalizeText(result && result.data ? result.data.text : "");
          payload.push({
            index,
            name: file.name,
            text,
            error: "",
            language,
            engine: "tesseract.js",
          });

          if (text) {
            addLog(`${file.name}: text extracted successfully.`, "success");
          } else {
            addLog(`${file.name}: no readable text detected.`, "info");
          }
        } catch (error) {
          const message = errorMessage(error);
          payload.push({
            index,
            name: file.name,
            text: "",
            error: message,
            language,
            engine: "tesseract.js",
          });
          addLog(`${file.name}: ${message}`, "error");
        } finally {
          URL.revokeObjectURL(objectUrl);
        }
      }
    } finally {
      await worker.terminate();
    }

    return payload;
  };

  const submitWithPayload = (payload, summaryText, summaryState = "success") => {
    payloadInput.value = JSON.stringify(payload);
    setSummary(summaryText, summaryState);
    setBusy(false);
    isProcessing = false;
    HTMLFormElement.prototype.submit.call(form);
  };

  ocrDisabledState = readDisabledState();
  if (!ocrDisabledState && isKnownUnsupportedHost()) {
    saveDisabledState(
      "Browser OCR is disabled on this hosting provider because WebAssembly worker initialization is not reliable there."
    );
  }
  if (ocrDisabledState) {
    setSummary("Browser OCR is unavailable on this host. Upload will continue without extracted text.", "warn");
    addLog(ocrDisabledState.reason, "warn");
  }

  form.addEventListener("submit", async (event) => {
    if (isProcessing) {
      event.preventDefault();
      return;
    }

    const files = Array.from(fileInput.files || []);
    payloadInput.value = "";

    if (files.length === 0) {
      return;
    }

    if (!isEnabled || mode === "server") {
      return;
    }

    if (ocrDisabledState) {
      event.preventDefault();
      clearLog();
      addLog(ocrDisabledState.reason, "warn");
      submitWithPayload(
        buildSkippedPayload(files, ocrDisabledState.reason),
        "Browser OCR is unavailable on this host. Uploading images without extracted text...",
        "warn"
      );
      return;
    }

    event.preventDefault();
    isProcessing = true;
    setBusy(true);
    clearLog();
    setSummary("Preparing browser OCR...", "running");

    let payload = [];
    try {
      if (!window.Tesseract || typeof window.Tesseract.createWorker !== "function") {
        payload = buildFailurePayload(files, "Browser OCR library failed to load.");
        addLog("Browser OCR library failed to load. The upload will continue without extracted text.", "error");
      } else {
        payload = await recognizeFiles(files);
      }
    } catch (error) {
      const message = errorMessage(error);
      if (shouldDisableBrowserOcr(message)) {
        saveDisabledState(message);
        payload = buildSkippedPayload(files, message);
        addLog(`Browser OCR is unavailable on this host: ${message}`, "warn");
      } else {
        payload = buildFailurePayload(files, message);
        addLog(`Browser OCR failed: ${message}`, "error");
      }
    }

    const hadErrors = payload.some((item) => item.error);
    const wasSkipped = payload.some((item) => item.skip_reason);
    submitWithPayload(
      payload,
      wasSkipped
        ? "Browser OCR is unavailable on this host. Uploading images without extracted text..."
        : hadErrors
          ? "Browser OCR finished with warnings. Uploading images now..."
          : "Browser OCR finished. Uploading images now...",
      wasSkipped || hadErrors ? "warn" : "success"
    );
  });
})();

// ========================================
// IMPROVED WYSIWYG RICH TEXT EDITOR
// Users see formatted text immediately as they type
// ========================================

class LiveRichTextEditor {
    constructor(textareaId, toolbarId) {
        this.textarea = document.getElementById(textareaId);
        this.toolbar = document.getElementById(toolbarId);

        if (!this.textarea) {
            console.error(`Textarea with id "${textareaId}" not found`);
            return;
        }

        this.init();
    }

    init() {
        // Hide original textarea but keep it for form submission
        this.textarea.style.display = "none";

        // Create WYSIWYG editor
        this.createEditor();
        this.createToolbar();
        this.attachEventListeners();

        // Load existing content
        if (this.textarea.value) {
            this.editor.innerHTML = this.convertMarkdownToHTML(
                this.textarea.value
            );
        }
    }

    createEditor() {
        this.editor = document.createElement("div");
        this.editor.className =
            "wysiwyg-editor border border-gray-300 rounded-lg px-4 py-3 min-h-[200px] max-h-[400px] overflow-y-auto focus:ring-2 focus:ring-orange-300 focus:border-orange-400 bg-white";
        this.editor.contentEditable = true;
        this.editor.setAttribute("spellcheck", "true");
        this.editor.setAttribute(
            "placeholder",
            "Describe your pet (sex, breed, color, distinctive features, etc.). You may also include reward information..."
        );

        // Enhanced styles for better WYSIWYG experience
        const style = document.createElement("style");
        style.textContent = `
            .wysiwyg-editor {
                line-height: 1.6;
                font-size: 14px;
                color: #1f2937;
            }
            
            .wysiwyg-editor:empty:before {
                content: attr(placeholder);
                color: #9CA3AF;
                pointer-events: none;
            }
            
            .wysiwyg-editor:focus {
                outline: none;
            }
            
            /* Headings with clear visual hierarchy */
            .wysiwyg-editor h3 {
                font-size: 1.25rem;
                font-weight: 700;
                margin-top: 1rem;
                margin-bottom: 0.5rem;
                color: #111827;
                line-height: 1.4;
            }
            
            .wysiwyg-editor h4 {
                font-size: 1.125rem;
                font-weight: 600;
                margin-top: 0.75rem;
                margin-bottom: 0.5rem;
                color: #374151;
                line-height: 1.4;
            }
            
            /* Text formatting */
            .wysiwyg-editor strong,
            .wysiwyg-editor b {
                font-weight: 700;
                color: #111827;
            }
            
            .wysiwyg-editor em,
            .wysiwyg-editor i {
                font-style: italic;
            }
            
            .wysiwyg-editor u {
                text-decoration: underline;
            }
            
            /* Lists with proper spacing */
            .wysiwyg-editor ul, 
            .wysiwyg-editor ol {
                margin: 0.75rem 0;
                padding-left: 2rem;
            }
            
            .wysiwyg-editor ul {
                list-style-type: disc;
            }
            
            .wysiwyg-editor ol {
                list-style-type: decimal;
            }
            
            .wysiwyg-editor li {
                margin: 0.5rem 0;
                padding-left: 0.25rem;
            }
            
            .wysiwyg-editor li::marker {
                color: #6b7280;
            }
            
            /* Horizontal rule */
            .wysiwyg-editor hr {
                margin: 1.5rem 0;
                border: none;
                border-top: 2px solid #e5e7eb;
            }
            
            /* Paragraphs */
            .wysiwyg-editor p {
                margin: 0.5rem 0;
            }
            
            .wysiwyg-editor p:first-child {
                margin-top: 0;
            }
            
            .wysiwyg-editor p:last-child {
                margin-bottom: 0;
            }
            
            /* Active toolbar button state */
            .toolbar-btn.active {
                background-color: #fef3c7 !important;
                border-color: #f59e0b !important;
                color: #92400e !important;
            }
        `;
        document.head.appendChild(style);

        this.textarea.parentNode.insertBefore(this.editor, this.textarea);

        // Update hidden textarea on content change (convert HTML to markdown for storage)
        this.editor.addEventListener("input", () => {
            this.updateTextarea();
        });

        // Update toolbar button states on selection change
        this.editor.addEventListener("mouseup", () => {
            this.updateToolbarState();
        });

        this.editor.addEventListener("keyup", () => {
            this.updateToolbarState();
        });

        // Ensure formatting is applied correctly
        this.editor.addEventListener("focus", () => {
            // Enable rich text editing
            document.execCommand("styleWithCSS", false, true);
        });
    }

    createToolbar() {
        if (!this.toolbar) {
            this.toolbar = document.createElement("div");
            this.toolbar.className =
                "rich-text-toolbar bg-gray-50 border border-gray-300 rounded-t-lg p-2 flex flex-wrap gap-2 mb-2";
            this.editor.parentNode.insertBefore(this.toolbar, this.editor);
        }

        const buttons = [
            {
                icon: "ph-text-bolder",
                title: "Bold",
                command: "bold",
                shortcut: "Ctrl+B",
            },
            {
                icon: "ph-text-italic",
                title: "Italic",
                command: "italic",
                shortcut: "Ctrl+I",
            },
            {
                icon: "ph-text-underline",
                title: "Underline",
                command: "underline",
                shortcut: "Ctrl+U",
            },
            {
                icon: "ph-list-bullets",
                title: "Bullet List",
                command: "insertUnorderedList",
            },
            {
                icon: "ph-list-numbers",
                title: "Numbered List",
                command: "insertOrderedList",
            },
            {
                icon: "ph-text-h-one",
                title: "Heading 1",
                command: "formatBlock",
                value: "H3",
            },
            {
                icon: "ph-text-h-two",
                title: "Heading 2",
                command: "formatBlock",
                value: "H4",
            },
            {
                icon: "ph-minus",
                title: "Divider",
                command: "insertHorizontalRule",
            },
            {
                icon: "ph-arrow-counter-clockwise",
                title: "Undo",
                command: "undo",
                shortcut: "Ctrl+Z",
            },
            {
                icon: "ph-arrow-clockwise",
                title: "Redo",
                command: "redo",
                shortcut: "Ctrl+Y",
            },
        ];

        this.toolbar.innerHTML = buttons
            .map(
                (btn) => `
            <button type="button" 
                class="toolbar-btn px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-100 active:bg-gray-200 transition text-gray-700 text-sm flex items-center gap-1"
                data-command="${btn.command}"
                ${btn.value ? `data-value="${btn.value}"` : ""}
                title="${btn.title}${
                    btn.shortcut ? " (" + btn.shortcut + ")" : ""
                }">
                <i class="ph-fill ${btn.icon}"></i>
                <span class="hidden sm:inline">${btn.title}</span>
            </button>
        `
            )
            .join("");

        // Add clear formatting button
        const clearBtn = document.createElement("button");
        clearBtn.type = "button";
        clearBtn.className =
            "toolbar-btn px-3 py-1.5 bg-white border border-gray-300 rounded hover:bg-gray-100 transition text-gray-700 text-sm flex items-center gap-1 ml-auto";
        clearBtn.innerHTML =
            '<i class="ph-fill ph-eraser"></i><span class="hidden sm:inline">Clear Format</span>';
        clearBtn.title = "Remove all formatting";
        clearBtn.onclick = () => this.clearFormatting();
        this.toolbar.appendChild(clearBtn);

        // Update editor border radius
        this.editor.classList.remove("rounded-lg");
        this.editor.classList.add("rounded-b-lg", "rounded-t-none");
    }

    attachEventListeners() {
        // Toolbar buttons
        this.toolbar
            .querySelectorAll(".toolbar-btn[data-command]")
            .forEach((btn) => {
                btn.addEventListener("click", (e) => {
                    e.preventDefault();
                    const command = btn.dataset.command;
                    const value = btn.dataset.value || null;
                    this.execCommand(command, value);
                });
            });

        // Keyboard shortcuts
        this.editor.addEventListener("keydown", (e) => {
            if (e.ctrlKey || e.metaKey) {
                switch (e.key.toLowerCase()) {
                    case "b":
                        e.preventDefault();
                        this.execCommand("bold");
                        break;
                    case "i":
                        e.preventDefault();
                        this.execCommand("italic");
                        break;
                    case "u":
                        e.preventDefault();
                        this.execCommand("underline");
                        break;
                    case "z":
                        if (e.shiftKey) {
                            e.preventDefault();
                            this.execCommand("redo");
                        } else {
                            e.preventDefault();
                            this.execCommand("undo");
                        }
                        break;
                    case "y":
                        e.preventDefault();
                        this.execCommand("redo");
                        break;
                }
            }
        });

        // Prevent default paste behavior and clean up pasted content
        this.editor.addEventListener("paste", (e) => {
            e.preventDefault();
            const text = e.clipboardData.getData("text/plain");
            document.execCommand("insertText", false, text);
        });
    }

    execCommand(command, value = null) {
        // Ensure editor has focus
        this.editor.focus();

        // Execute the command - this will apply HTML formatting directly
        document.execCommand(command, false, value);

        // Update the hidden textarea with markdown version
        this.updateTextarea();

        // Update toolbar button states
        setTimeout(() => {
            this.updateToolbarState();
        }, 10);
    }

    updateToolbarState() {
        // Update button states to show which formatting is active
        this.toolbar
            .querySelectorAll(".toolbar-btn[data-command]")
            .forEach((btn) => {
                const command = btn.dataset.command;
                const value = btn.dataset.value;

                let isActive = false;

                try {
                    if (value) {
                        // For formatBlock commands, check if current block matches
                        const blockType =
                            document.queryCommandValue("formatBlock");
                        isActive =
                            blockType.toLowerCase() === value.toLowerCase();
                    } else {
                        // For other commands, use queryCommandState
                        isActive = document.queryCommandState(command);
                    }
                } catch (e) {
                    // Ignore errors for commands that don't support queryCommandState
                }

                if (isActive) {
                    btn.classList.add("active");
                } else {
                    btn.classList.remove("active");
                }
            });
    }

    clearFormatting() {
        if (window.getSelection) {
            const selection = window.getSelection();
            if (!selection.rangeCount) return;

            const range = selection.getRangeAt(0);
            const selectedText = range.toString();

            if (selectedText) {
                // Remove formatting from selected text
                document.execCommand("removeFormat", false, null);
                document.execCommand("formatBlock", false, "div");
            } else {
                // Clear all formatting in editor
                const text = this.editor.innerText;
                this.editor.innerHTML = text.replace(/\n/g, "<br>");
            }
            this.updateTextarea();
            this.updateToolbarState();
        }
    }

    updateTextarea() {
        // Convert HTML from the editor back to markdown for storage in textarea
        // The editor itself stays as HTML so users see formatting
        const markdown = this.convertHTMLToMarkdown(this.editor.innerHTML);
        this.textarea.value = markdown;

        // Trigger change event for any listeners
        const event = new Event("change", { bubbles: true });
        this.textarea.dispatchEvent(event);
    }

    convertHTMLToMarkdown(html) {
        let text = html;

        // Convert headings
        text = text.replace(/<h3[^>]*>(.*?)<\/h3>/gi, "# $1\n");
        text = text.replace(/<h4[^>]*>(.*?)<\/h4>/gi, "## $1\n");

        // Convert bold
        text = text.replace(/<strong[^>]*>(.*?)<\/strong>/gi, "**$1**");
        text = text.replace(/<b[^>]*>(.*?)<\/b>/gi, "**$1**");

        // Convert italic
        text = text.replace(/<em[^>]*>(.*?)<\/em>/gi, "*$1*");
        text = text.replace(/<i[^>]*>(.*?)<\/i>/gi, "*$1*");

        // Convert underline (markdown doesn't support underline, but we'll preserve it with HTML)
        text = text.replace(/<u[^>]*>(.*?)<\/u>/gi, "<u>$1</u>");

        // Convert lists
        text = text.replace(/<ul[^>]*>/gi, "");
        text = text.replace(/<\/ul>/gi, "\n");
        text = text.replace(/<ol[^>]*>/gi, "");
        text = text.replace(/<\/ol>/gi, "\n");
        text = text.replace(/<li[^>]*>(.*?)<\/li>/gi, "• $1\n");

        // Convert HR
        text = text.replace(/<hr[^>]*>/gi, "\n---\n");

        // Convert paragraphs and line breaks
        text = text.replace(/<\/p>/gi, "\n");
        text = text.replace(/<p[^>]*>/gi, "");
        text = text.replace(/<br\s*\/?>/gi, "\n");

        // Remove remaining HTML tags
        text = text.replace(/<[^>]+>/g, "");

        // Clean up entities
        text = text.replace(/&nbsp;/g, " ");
        text = text.replace(/&amp;/g, "&");
        text = text.replace(/&lt;/g, "<");
        text = text.replace(/&gt;/g, ">");

        // Clean up extra newlines
        text = text.replace(/\n{3,}/g, "\n\n");

        return text.trim();
    }

    convertMarkdownToHTML(markdown) {
        let html = markdown;

        // Convert headings
        html = html.replace(/^# (.+)$/gm, "<h3>$1</h3>");
        html = html.replace(/^## (.+)$/gm, "<h4>$1</h4>");

        // Convert bold
        html = html.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");

        // Convert italic
        html = html.replace(/\*(.+?)\*/g, "<em>$1</em>");

        // Convert bullet lists
        html = html.replace(/^• (.+)$/gm, "<li>$1</li>");
        html = html.replace(/(<li>.*<\/li>\n?)+/g, "<ul>$&</ul>");

        // Convert numbered lists
        html = html.replace(/^\d+\. (.+)$/gm, "<li>$1</li>");
        html = html.replace(/(<li>.*<\/li>\n?)+/g, "<ol>$&</ol>");

        // Convert dividers
        html = html.replace(/^---$/gm, "<hr>");

        // Convert line breaks (but preserve existing <br> tags)
        html = html.replace(/\n/g, "<br>");

        return html;
    }
}

// Initialize on page load
document.addEventListener("DOMContentLoaded", function () {
    const textarea = document.querySelector('textarea[name="pet_description"]');
    if (textarea) {
        new LiveRichTextEditor("pet_description", "pet_description_toolbar");
    }
});

// Export for use in other modules
if (typeof module !== "undefined" && module.exports) {
    module.exports = { LiveRichTextEditor };
}

import { CalendarManager } from '../parts/CalendarManager.js';
import { Confirm } from '../parts/Confirm.js';
import { ClipboardCopy } from '../parts/ClipboardCopy.js';
import { InputToggleManager } from '../parts/InputToggleManager.js';

export class AppController {
  constructor() {
    this.calendarManager = new CalendarManager();
    this.confirm = new Confirm();
    this.clipboardCopy = new ClipboardCopy();
    this.inputToggleManager = new InputToggleManager();
  }

  run() {
    this.confirm.run();
    this.calendarManager.run();
    this.clipboardCopy.run();
    this.inputToggleManager.run();
  }
}

import { CalendarManager } from '../views/CalendarManager.js';
import { Confirm } from '../views/Confirm.js';
import { ClipboardCopy } from '../views/ClipboardCopy.js';
import { InputToggleManager } from '../views/InputToggleManager.js';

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

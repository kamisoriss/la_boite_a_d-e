import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Espaceclient } from './espaceclient';

describe('Espaceclient', () => {
  let component: Espaceclient;
  let fixture: ComponentFixture<Espaceclient>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [Espaceclient],
    }).compileComponents();

    fixture = TestBed.createComponent(Espaceclient);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

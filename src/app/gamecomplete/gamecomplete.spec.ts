import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Gamecomplete } from './gamecomplete';

describe('Gamecomplete', () => {
  let component: Gamecomplete;
  let fixture: ComponentFixture<Gamecomplete>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [Gamecomplete],
    }).compileComponents();

    fixture = TestBed.createComponent(Gamecomplete);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});

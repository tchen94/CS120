import "./App.css";

const NUMBERS_AND_COLORS = {
  1: { color: "#d9acf2", number: 1 },
  2: { color: "#a25d61", number: 2 },
  3: { color: "#bc7943", number: 3 },
  4: { color: "#7bb3a3", number: 4 },
  5: { color: "#228e35", number: 5 },
  6: { color: "#8d763e", number: 6 },
  7: { color: "#3a7fac", number: 7 },
  8: { color: "#390d81", number: 8 },
  9: { color: "#e3d383", number: 9 },
};

// I want to match the grid order from the example in the hw doc
const GRID_ORDER = [7, 8, 9, 4, 5, 6, 1, 2, 3];
// Good candidate for a constant, naming convention wise I would use MY_COLORS
const MyColors = GRID_ORDER.map((number) => NUMBERS_AND_COLORS[number]);

/**************\
 *  COMPONENTS *
 **************/
// On hover, the blocks should have a white background with black text.
// When leaving hover, the blocks should return to their original color and text color.
const handleBlockHover = (event) => {
  const block = event.target;
  // Grabbing the original color and text color, so on mouse leave it returns to normal
  const originalColor = block.style.backgroundColor;
  const originalTextColor = block.style.color;
  // Changing the background color and text color on hover
  block.style.backgroundColor = "white";
  block.style.color = "black";
  // This is where we handle the reverse of the hover effect
  block.addEventListener("mouseleave", () => {
    block.style.backgroundColor = originalColor;
    block.style.color = originalTextColor;
  });
};

const Block = ({ color, number }) => {
  console.log({ color, number });
  return (
    <div
      className="block"
      style={{ backgroundColor: color }}
      onMouseEnter={handleBlockHover}
    >
      {number}
    </div>
  );
};

const ColorGrid = ({ colorArray }) => {
  return (
    <div className="color-grid">
      {colorArray.map((item) => (
        <Block key={item.number} color={item.color} number={item.number} />
      ))}
    </div>
  );
};

function App() {
  return (
    <>
      <ColorGrid colorArray={MyColors} />
    </>
  );
}

export default App;
